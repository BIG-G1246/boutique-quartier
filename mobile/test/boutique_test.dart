import 'dart:convert';

import 'package:boutique_mobile/alertes.dart';
import 'package:boutique_mobile/boutique.dart';
import 'package:boutique_mobile/main.dart';
import 'package:boutique_mobile/theme.dart';
import 'package:boutique_mobile/ticket.dart';
import 'package:flutter/widgets.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';
import 'package:shared_preferences/shared_preferences.dart';

class FauxNotifieur implements Notifieur {
  final List<String> montrees = [];
  @override
  Future<void> demanderPermission() async {}
  @override
  Future<void> montrer(int id, String titre, String corps) async => montrees.add('$titre | $corps');
}

/// Un faux serveur, avec le réseau qu'on peut couper.
class FauxServeur {
  bool reseau = true;
  int stock = 10;
  String? refus;
  (int, String)? panne; // réponse d'un serveur en pleine mise à jour, ou d'un Wi-Fi public
  final Map<String, Map<String, dynamic>> recues = {};

  late final client = MockClient((r) async {
    if (!reseau) throw http.ClientException('coupé');
    if (panne case (final code, final corps)) return http.Response(corps, code);
    http.Response json(Object o, [int code = 200]) =>
        http.Response(jsonEncode(o), code, headers: {'content-type': 'application/json; charset=utf-8'});
    final chemin = r.url.path.split('/api/').last;
    if (chemin == 'connexion') {
      return json({
        'jeton': 'abc',
        'utilisateur': {'id': 1, 'nom': 'Awa', 'gerant': false},
      });
    }
    if (chemin.endsWith('version.txt')) return http.Response('1.2.9\n', 200);
    if (r.headers['Authorization'] != 'Bearer abc') return json({'message': 'non'}, 401);
    if (chemin == 'ventes' && r.method == 'POST') {
      if (refus != null) {
        return json({
          'message': refus!,
          'errors': {
            'lignes': [refus!],
          },
        }, 422);
      }
      final v = jsonDecode(r.body) as Map<String, dynamic>;
      if (!recues.containsKey(v['reference'])) stock -= v['lignes'][0]['quantite'] as int;
      recues[v['reference']] = v;
      return json({'id': recues.length});
    }
    if (chemin == 'ventes') return json([]);
    if (chemin == 'alertes') {
      return json([
        if (stock <= 3)
          {'id': 7, 'nom': 'Riz 1 kg', 'stock': stock, 'etat': stock == 0 ? 'epuise' : 'bas', 'detail': stock == 0 ? 'Épuisé' : 'Reste $stock'},
      ]);
    }
    return json({
      'nom': 'Boutique',
      'adresse': null,
      'telephone': null,
      'produits': [
        {'id': 7, 'nom': 'Riz 1 kg', 'categorie': 'Alimentation', 'prix': 1000, 'stock': stock, 'stock_bas': stock <= 3, 'photo': null},
      ],
      'clients': [],
      'chiffres': null,
    });
  });
}

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();
  late FauxServeur serveur;

  Future<Boutique> ouvrir() async {
    final b = Boutique(client: serveur.client);
    await b.demarrer();
    addTearDown(b.dispose);
    return b;
  }

  setUp(() {
    serveur = FauxServeur();
    SharedPreferences.setMockInitialValues({});
    FlutterSecureStorage.setMockInitialValues({});
  });

  test('une vente en ligne reçoit son numéro et baisse le stock', () async {
    final b = await ouvrir();
    await b.connecter('192.168.1.20:8000/', 'awa@boutique.cg', 'x');
    expect(b.serveur, 'http://192.168.1.20:8000');
    b.changer(b.produits.first, 1);
    b.changer(b.produits.first, 1);
    final v = await b.vendre();
    await pumpEventQueue();
    expect(v.id, 1);
    expect(v.total, 2000);
    expect(b.panier, isEmpty);
    expect(b.stockDe(b.produits.first), 8);
  });

  test('hors ligne, la vente survit à la fermeture et part une seule fois', () async {
    var b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    serveur.reseau = false;
    b.changer(b.produits.first, 1);
    final v = await b.vendre();
    expect(v.id, isNull);
    expect(b.enLigne, isFalse);
    expect(b.stockDe(b.produits.first), 9);

    b = await ouvrir(); // application rouverte, toujours sans réseau
    await pumpEventQueue();
    expect(b.connecte, isTrue);
    expect(b.attente, hasLength(1));

    serveur.reseau = true;
    await b.actualiser();
    await b.actualiser();
    expect(b.attente, isEmpty);
    expect(serveur.recues.keys, [v.reference]);
    expect(b.stockDe(b.produits.first), 9);
  });

  test('le mode de paiement part avec la vente, même gardée hors ligne', () async {
    var b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    serveur.reseau = false;
    b.changer(b.produits.first, 1);
    final v = await b.vendre(mode: 'mtn_momo');
    expect(v.paiement, 'Payé comptant (MTN MoMo)');

    b = await ouvrir();
    await pumpEventQueue();
    serveur.reseau = true;
    await b.actualiser();
    expect(serveur.recues[v.reference]!['mode_paiement'], 'mtn_momo');
    expect(Vente.json({...v.json(), 'annulee': true}).paiement, 'Vente annulée');
  });

  test('une vente refusée au retour du réseau reste visible avec la raison', () async {
    final b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    serveur.reseau = false;
    b.changer(b.produits.first, 1);
    await b.vendre();
    serveur
      ..reseau = true
      ..refus = 'Stock insuffisant';
    await b.actualiser();
    expect(b.attente.single.refus, 'Stock insuffisant');
  });

  test('pendant une mise à jour de la boutique, la vente attend puis part', () async {
    final b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    for (final panne in [(503, '<html>Mise à jour</html>'), (200, '<html>Wi-Fi public</html>'), (404, '{"message":"absent"}'), (429, '{}')]) {
      serveur.panne = panne;
      b.changer(b.produits.first, 1);
      await b.vendre();
      await b.actualiser();
      expect(b.attente.single.refus, isNull, reason: '$panne');
      serveur.panne = null;
      await b.actualiser();
      expect(b.attente, isEmpty, reason: '$panne');
    }
    expect(serveur.recues, hasLength(4));
  });

  test('des données laissées par une autre version ne bloquent pas l\'ouverture', () async {
    final bonne = Vente(reference: 'r1', date: DateTime(2026), lignes: [Ligne('Riz', 1, 1000, produitId: 7)], total: 1000, credit: false, vendeur: 'Awa', vendeurId: 1);
    SharedPreferences.setMockInitialValues({
      'utilisateur': '{"id":1,"nom":"Awa","gerant":false}',
      'boutique': '{"inconnu":true}',
      'attente': jsonEncode([{'autre': 'format'}, bonne.json()]),
    });
    FlutterSecureStorage.setMockInitialValues({'jeton': 'abc'});
    serveur.reseau = false;
    final b = await ouvrir();
    await pumpEventQueue();
    expect(b.connecte, isTrue);
    expect(b.attente.single.reference, 'r1');
    expect((await SharedPreferences.getInstance()).getStringList('attente_illisible')!.single, contains('autre'));
  });

  test('un refus immédiat garde le panier', () async {
    final b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    serveur.refus = 'Stock insuffisant';
    b.changer(b.produits.first, 1);
    await expectLater(b.vendre(), throwsA(isA<Refus>()));
    expect(b.attente, isEmpty);
    expect(b.articles, 1);
  });

  test('on ne met pas au panier plus que le stock', () async {
    serveur.stock = 1;
    final b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    b.changer(b.produits.first, 1);
    b.changer(b.produits.first, 1);
    expect(b.articles, 1);
  });

  test('une notification par baisse, puis une autre quand le produit est épuisé', () async {
    final n = FauxNotifieur();
    final b = Boutique(client: serveur.client, notifieur: n);
    await b.demarrer();
    addTearDown(b.dispose);
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    await pumpEventQueue();
    expect(n.montrees, isEmpty);

    serveur.stock = 2; // vendu sur un autre appareil
    await b.surveiller();
    await b.surveiller();
    expect(n.montrees, ['Riz 1 kg | Reste 2']);
    expect(b.aRefaire.single.stock, 2);

    serveur.stock = 0;
    await b.surveiller();
    expect(n.montrees.last, 'Riz 1 kg | Épuisé');

    serveur.stock = 10;
    await b.surveiller();
    expect(b.aRefaire, isEmpty);
    serveur.stock = 1;
    await b.surveiller();
    expect(n.montrees, hasLength(3));
  });

  test('application fermée : les alertes et la nouvelle version arrivent une seule fois', () async {
    final b = await ouvrir();
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    await pumpEventQueue();
    serveur.stock = 0;
    final n = FauxNotifieur(), memoire = await SharedPreferences.getInstance();
    for (var i = 0; i < 2; i++) {
      await surveillerEnFond(memoire, serveur.client, const FlutterSecureStorage(), n, installee: '1.2.8');
    }
    expect(n.montrees, hasLength(2));
    expect(n.montrees.first, 'Riz 1 kg | Épuisé');
    expect(n.montrees.last, startsWith('Nouvelle version disponible'));
    expect(await chercherVersion(memoire, serveur.client, n, installee: '1.2.9'), isNull);
    expect(plusRecente('1.2.10', '1.2.9'), isTrue);
  });

  testWidgets('la cloche montre le nombre et la liste', (t) async {
    serveur.stock = 0;
    final b = Boutique(client: serveur.client);
    await b.demarrer();
    await t.pumpWidget(Application(b));
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    await t.pumpAndSettle();
    b.nouvelleVersion = '1.2.9';
    b.notifyListeners();
    await t.pumpAndSettle();
    expect(find.text('2'), findsOneWidget);
    await t.tap(find.byTooltip('Notifications'));
    await t.pumpAndSettle();
    expect(find.text('Nouvelle version disponible (1.2.9)'), findsOneWidget);
    expect(find.text('Télécharger'), findsOneWidget);
    expect(find.text('Épuisé'), findsWidgets);
    await t.pumpWidget(const SizedBox());
    b.dispose();
  });

  test('adresse de la boutique : https en ligne, http sur le PC', () {
    expect(adresseComplete(' ma-boutique.alwaysdata.net/ '), 'https://ma-boutique.alwaysdata.net');
    expect(adresseComplete('192.168.1.20:8000'), 'http://192.168.1.20:8000');
    expect(adresseComplete('192.168.1.20'), 'http://192.168.1.20');
    expect(adresseComplete('https://a.cg'), 'https://a.cg');
  });

  test('montants, référence et ticket PDF', () async {
    expect(fcfa(1250000), '1\u00A0250\u00A0000\u00A0FCFA');
    expect(nouvelleReference(), matches(RegExp(r'^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$')));
    final b = await ouvrir();
    final v = Vente(id: 3, date: DateTime(2026, 12, 22, 9, 5), lignes: [Ligne('Mɔsɛ', 2, 500)], total: 1000, credit: false, vendeur: 'Awa');
    expect(latin1.decode((await ticketPdf(b, v)).sublist(0, 4)), '%PDF');
  });

  testWidgets('de la connexion au ticket', (t) async {
    final b = Boutique(client: serveur.client);
    await b.demarrer();
    await t.pumpWidget(Application(b));
    expect(find.text('Se connecter'), findsOneWidget);
    await b.connecter('boutique', 'awa@boutique.cg', 'x');
    await t.pumpAndSettle();
    expect(find.text('Chiffres'), findsNothing); // réservé au gérant
    await t.tap(find.text('Riz 1 kg'));
    await t.pumpAndSettle();
    await t.tap(find.text('Voir le panier (1)'));
    await t.pumpAndSettle();
    await t.tap(find.text('Confirmer la vente'));
    await t.pumpAndSettle();
    expect(find.text('Vente enregistrée'), findsOneWidget);
    expect(find.text('Ticket n° 1'), findsOneWidget);
    await t.pumpWidget(const SizedBox());
    b.dispose();
  });
}
