import 'dart:async';
import 'dart:convert';
import 'dart:math';

import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

import 'alertes.dart';

class Produit {
  Produit(Map<String, dynamic> j)
    : id = j['id'],
      nom = j['nom'],
      categorie = j['categorie'] ?? '',
      prix = j['prix'],
      stock = j['stock'],
      stockBas = j['stock_bas'] ?? false,
      photo = j['photo'];

  final int id, prix, stock;
  final String nom, categorie;
  final bool stockBas;
  final String? photo;
}

class Client {
  Client(Map<String, dynamic> j) : id = j['id'], nom = j['nom'], telephone = j['telephone'], dette = j['dette'];

  final int id, dette;
  final String nom;
  final String? telephone;
}

class Ligne {
  Ligne(this.nom, this.quantite, this.prix, {this.produitId});
  Ligne.json(Map<String, dynamic> j) : this(j['nom'], j['quantite'], j['prix'], produitId: j['produit_id']);

  final String nom;
  final int quantite, prix;
  final int? produitId;

  int get total => quantite * prix;
  Map<String, dynamic> json() => {'nom': nom, 'quantite': quantite, 'prix': prix, 'produit_id': produitId};
}

/// Une vente. Sans numéro [id], elle attend encore sur le téléphone.
class Vente {
  Vente({
    this.id,
    this.reference,
    required this.date,
    required this.lignes,
    required this.total,
    required this.credit,
    this.mode,
    this.annulee = false,
    this.client,
    this.clientId,
    required this.vendeur,
    this.vendeurId,
    this.refus,
  });

  Vente.json(Map<String, dynamic> j)
    : this(
        id: j['id'],
        reference: j['reference'],
        date: DateTime.parse(j['date']).toLocal(),
        lignes: [for (final l in j['lignes']) Ligne.json(l)],
        total: j['total'],
        credit: j['credit'],
        mode: j['mode'],
        annulee: j['annulee'] ?? false,
        client: j['client'],
        clientId: j['client_id'],
        vendeur: j['vendeur'],
        vendeurId: j['vendeur_id'],
        refus: j['refus'],
      );

  int? id;
  final String? reference;
  final DateTime date;
  final List<Ligne> lignes;
  final int total;
  final bool credit, annulee;
  final String? mode; // comment une vente au comptant a été payée
  final String? client;
  final int? clientId, vendeurId;
  final String vendeur;
  String? refus;

  /// La phrase au bas du ticket.
  String get paiement {
    if (annulee) return 'Vente annulée';
    if (credit) return 'À crédit : $client';
    return 'Payé comptant (${modesPaiement[mode] ?? 'Espèces'})';
  }

  Map<String, dynamic> json() => {
    'id': id,
    'reference': reference,
    'date': date.toUtc().toIso8601String(),
    'lignes': [for (final l in lignes) l.json()],
    'total': total,
    'credit': credit,
    'mode': mode,
    'annulee': annulee,
    'client': client,
    'client_id': clientId,
    'vendeur': vendeur,
    'vendeur_id': vendeurId,
    'refus': refus,
  };
}

/// Les façons de payer, les mêmes que sur le site.
const modesPaiement = {'especes': 'Espèces', 'mtn_momo': 'MTN MoMo', 'airtel_money': 'Airtel Money'};

/// Le serveur a répondu non, avec une explication à montrer.
class Refus implements Exception {
  Refus(this.message);
  final String message;
  @override
  String toString() => message;
}

/// Le serveur n'a pas répondu : pas de réseau, ou PC éteint.
class HorsLigne implements Exception {
  @override
  String toString() => 'La boutique ne répond pas. Vérifie le Wi-Fi et que le PC est allumé.';
}

/// Toutes les données de l'application, et les échanges avec le serveur Laravel.
class Boutique extends ChangeNotifier {
  Boutique({http.Client? client, this.coffre = const FlutterSecureStorage(), this.notifieur}) : _http = client ?? http.Client();

  final http.Client _http;
  final FlutterSecureStorage coffre; // zone chiffrée du téléphone, pour le jeton
  final Notifieur? notifieur;
  late SharedPreferences _memoire;
  String? _jeton;
  Timer? _minuteur, _surveillance;
  bool _envoi = false;

  String serveur = '';
  String nom = 'Boutique de quartier';
  String? adresse, telephone, message;
  int? utilisateurId;
  String utilisateur = '';
  bool gerant = false, enLigne = true;
  List<Produit> produits = [];
  List<Client> clients = [];
  List<Vente> ventes = [], attente = [];
  Map<String, dynamic>? chiffres;
  String? nouvelleVersion; // plus récente que cette application
  final Map<int, int> panier = {}; // numéro du produit -> quantité

  bool get connecte => _jeton != null;

  // ---------- Démarrage et connexion ----------

  Future<void> demarrer() async {
    _memoire = await SharedPreferences.getInstance();
    serveur = _memoire.getString('serveur') ?? '';
    await _lireAttente();
    try {
      _jeton = await coffre.read(key: 'jeton');
    } catch (_) {
      _jeton = null; // coffre illisible après une restauration du téléphone : on redemande la connexion
    }
    final u = _memoire.getString('utilisateur');
    if (u == null) _jeton = null;
    if (_jeton != null) {
      _lireUtilisateur(jsonDecode(u!));
      final donnees = _memoire.getString('boutique'), anciennes = _memoire.getString('ventes');
      try {
        if (donnees != null) _lireBoutique(jsonDecode(donnees));
        if (anciennes != null) ventes = [for (final v in jsonDecode(anciennes)) Vente.json(v)];
      } catch (_) {
        // Copie laissée par une autre version de l'application : le serveur la redonnera
      }
      unawaited(actualiser().then((_) => surveiller()));
    }
    _surveillance = Timer.periodic(const Duration(minutes: 1), (_) => surveiller());
    _minuteur = Timer.periodic(const Duration(seconds: 20), (_) {
      if (connecte && (!enLigne || attente.any((v) => v.refus == null))) actualiser();
    });
  }

  /// Une vente illisible n'empêche pas l'application de s'ouvrir, et n'est jamais effacée : elle est mise de côté.
  Future<void> _lireAttente() async {
    final texte = _memoire.getString('attente') ?? '[]';
    attente = [];
    var illisible = false;
    try {
      for (final v in jsonDecode(texte)) {
        try {
          attente.add(Vente.json(v));
        } catch (_) {
          illisible = true;
        }
      }
    } catch (_) {
      illisible = true;
    }
    if (!illisible) return;
    await _memoire.setStringList('attente_illisible', [...?_memoire.getStringList('attente_illisible'), texte]);
    await _garderAttente();
  }

  @override
  void dispose() {
    _minuteur?.cancel();
    _surveillance?.cancel();
    super.dispose();
  }

  Future<void> connecter(String adresseServeur, String email, String motDePasse) async {
    serveur = adresseComplete(adresseServeur);
    final r = await _demander('POST', 'connexion', {'email': email.trim(), 'password': motDePasse});
    _jeton = r['jeton'];
    _lireUtilisateur(r['utilisateur']);
    await coffre.write(key: 'jeton', value: _jeton);
    await _memoire.setString('serveur', serveur);
    await _memoire.setString('utilisateur', jsonEncode(r['utilisateur']));
    await actualiser();
    unawaited(surveiller());
  }

  Future<void> deconnecter() async {
    try {
      await _demander('POST', 'deconnexion');
    } catch (_) {
      // Sans réseau, le jeton est quand même effacé du téléphone
    }
    await _oublier();
  }

  // Efface les données de la personne, mais garde les ventes en attente
  Future<void> _oublier() async {
    _jeton = null;
    produits = [];
    clients = [];
    ventes = [];
    chiffres = null;
    panier.clear();
    await coffre.delete(key: 'jeton');
    for (final cle in ['utilisateur', 'boutique', 'ventes', 'alertes_vues']) {
      await _memoire.remove(cle);
    }
    notifyListeners();
  }

  void _lireUtilisateur(Map<String, dynamic> u) {
    utilisateurId = u['id'];
    utilisateur = u['nom'];
    gerant = u['gerant'];
  }

  void _lireBoutique(Map<String, dynamic> j) {
    nom = j['nom'];
    adresse = j['adresse'];
    telephone = j['telephone'];
    message = j['message'];
    produits = [for (final p in j['produits']) Produit(p)];
    clients = [for (final c in j['clients']) Client(c)];
    chiffres = j['chiffres'];
    panier.removeWhere((id, _) => !produits.any((p) => p.id == id));
  }

  // ---------- Échanges avec le serveur ----------

  Future<dynamic> _demander(String methode, String chemin, [Map<String, dynamic>? corps]) async {
    http.Response r;
    try {
      final requete = http.Request(methode, Uri.parse('$serveur/api/$chemin'))
        ..headers.addAll({'Accept': 'application/json', if (_jeton != null) 'Authorization': 'Bearer $_jeton'});
      if (corps != null) {
        requete.headers['Content-Type'] = 'application/json';
        requete.body = jsonEncode(corps);
      }
      r = await http.Response.fromStream(await _http.send(requete)).timeout(const Duration(seconds: 12));
    } on FormatException {
      throw Refus('L\'adresse de la boutique n\'est pas correcte.');
    } catch (_) {
      throw HorsLigne();
    }
    if (r.statusCode == 204) return null;

    dynamic j;
    try {
      j = jsonDecode(utf8.decode(r.bodyBytes));
    } catch (_) {
      // Déjà connecté : page d'un Wi-Fi public ou de l'hébergeur en panne. On réessaiera, la vente reste en attente.
      if (_jeton != null) throw HorsLigne();
      throw Refus('Cette adresse ne mène pas à la boutique.');
    }
    if (r.statusCode < 300) return j;
    if (r.statusCode == 401) {
      await _oublier();
      throw Refus('Ta connexion a expiré. Connecte-toi de nouveau.');
    }
    if (r.statusCode == 422) {
      final erreurs = j['errors'] as Map<String, dynamic>?;
      throw Refus(erreurs == null || erreurs.isEmpty ? j['message'] : erreurs.values.first[0]);
    }
    if (r.statusCode == 429 && chemin == 'connexion') throw Refus('Trop d\'essais. Attends une minute.');
    if (r.statusCode >= 500) throw HorsLigne(); // panne du serveur : on réessaiera
    // Pendant une mise à jour, une adresse peut manquer un moment : ce n'est pas un refus de la vente
    if (_jeton != null && chemin == 'ventes') throw HorsLigne();
    throw Refus('Le serveur a refusé la demande (erreur ${r.statusCode}).');
  }

  /// Envoie les ventes en attente, puis reprend les données à jour.
  Future<void> actualiser() async {
    if (_envoi || !connecte) return;
    _envoi = true;
    try {
      for (final v in [...attente]) {
        // Une vente part toujours au nom de la personne qui l'a faite
        if (v.refus != null || v.vendeurId != utilisateurId) continue;
        try {
          await _envoyer(v);
        } on Refus catch (e) {
          if (!connecte) return;
          v.refus = e.message;
          await _garderAttente();
        }
      }
      final b = await _demander('GET', 'boutique');
      final l = await _demander('GET', 'ventes');
      _lireBoutique(b);
      ventes = [for (final v in l) Vente.json(v)];
      enLigne = true;
      await _memoire.setString('boutique', jsonEncode(b));
      await _memoire.setString('ventes', jsonEncode(l));
    } on HorsLigne {
      enLigne = false;
    } on Refus {
      // Connexion expirée : l'écran de connexion s'affiche de lui-même
    } finally {
      _envoi = false;
      notifyListeners();
    }
  }

  /// Les produits que montre la cloche, les épuisés d'abord.
  List<Produit> get aRefaire => [
    for (final p in produits)
      if (p.stockBas || stockDe(p) == 0) p,
  ]..sort((a, b) => stockDe(a).compareTo(stockDe(b)));

  /// Chaque minute, application ouverte : du nouveau dans le stock, ou une nouvelle version ?
  Future<void> surveiller() async {
    if (!connecte) return;
    try {
      final a = await _demander('GET', 'alertes') as List;
      if (!connecte) return;
      await signalerStock(_memoire, a, notifieur);
      final ici = {for (final p in produits) if (p.stockBas) p.id: p.stock};
      if (!mapEquals(ici, {for (final x in a) x['id'] as int: x['stock'] as int})) await actualiser();
    } catch (_) {
      // Boutique injoignable, ou pas encore mise à jour : la cloche garde ce qu'elle sait
    }
    final version = await chercherVersion(_memoire, _http, notifieur);
    if (version != nouvelleVersion) {
      nouvelleVersion = version;
      notifyListeners();
    }
  }

  Future<void> _envoyer(Vente v) async {
    final r = await _demander('POST', 'ventes', {
      'reference': v.reference,
      'faite_le': v.date.toUtc().toIso8601String(),
      'type_paiement': v.credit ? 'credit' : 'comptant',
      if (!v.credit) 'mode_paiement': v.mode ?? 'especes',
      'client_id': v.clientId,
      'lignes': [
        for (final l in v.lignes) {'produit_id': l.produitId, 'quantite': l.quantite},
      ],
    });
    v.id = r['id'];
    attente.remove(v);
    await _garderAttente();
  }

  Future<void> _garderAttente() => _memoire.setString('attente', jsonEncode([for (final v in attente) v.json()]));

  // ---------- Panier et vente ----------

  /// Le stock du serveur, moins ce qui est déjà vendu sur ce téléphone.
  int stockDe(Produit p) {
    var reste = p.stock;
    for (final v in attente) {
      for (final l in v.lignes) {
        if (l.produitId == p.id) reste -= l.quantite;
      }
    }
    return max(0, reste);
  }

  void changer(Produit p, int ecart) {
    final q = (panier[p.id] ?? 0) + ecart;
    if (q <= 0) {
      panier.remove(p.id);
    } else if (q <= stockDe(p)) {
      panier[p.id] = q;
    }
    notifyListeners();
  }

  List<(Produit, int)> get contenu => [
    for (final e in panier.entries) (produits.firstWhere((p) => p.id == e.key), e.value),
  ];
  int get total => contenu.fold(0, (s, e) => s + e.$1.prix * e.$2);
  int get articles => panier.values.fold(0, (s, q) => s + q);

  /// Enregistre la vente sur le téléphone d'abord, puis l'envoie. Sans réseau, elle partira plus tard.
  Future<Vente> vendre({Client? aCredit, String mode = 'especes'}) async {
    final v = Vente(
      reference: nouvelleReference(),
      date: DateTime.now(),
      lignes: [for (final (p, q) in contenu) Ligne(p.nom, q, p.prix, produitId: p.id)],
      total: total,
      credit: aCredit != null,
      mode: aCredit == null ? mode : null,
      client: aCredit?.nom,
      clientId: aCredit?.id,
      vendeur: utilisateur,
      vendeurId: utilisateurId,
    );
    attente.add(v);
    await _garderAttente();
    if (!_envoi) {
      _envoi = true;
      try {
        await _envoyer(v);
        enLigne = true;
      } on HorsLigne {
        enLigne = false;
      } on Refus {
        // Refus immédiat (stock changé entre-temps) : rien n'est enregistré, le panier reste
        if (connecte) {
          attente.remove(v);
          await _garderAttente();
        }
        rethrow;
      } finally {
        _envoi = false;
      }
    }
    panier.clear();
    notifyListeners();
    if (v.id != null) unawaited(actualiser().then((_) => surveiller()));
    return v;
  }

  Future<void> reessayer(Vente v) async {
    v.refus = null;
    await actualiser();
  }

  Future<void> abandonner(Vente v) async {
    attente.remove(v);
    await _garderAttente();
    notifyListeners();
  }

  // ---------- Clients ----------

  Future<void> ajouterClient(String nomClient, String tel) async {
    await _demander('POST', 'clients', {'nom': nomClient.trim(), 'telephone': tel.trim().isEmpty ? null : tel.trim()});
    await actualiser();
  }

  Future<void> encaisser(Client c, int montant, String mode) async {
    await _demander('POST', 'clients/${c.id}/paiements', {'montant': montant, 'mode_paiement': mode});
    await actualiser();
  }
}

/// « ma-boutique.alwaysdata.net » est en ligne, donc en https. « 192.168.1.20:8000 » est le PC, en http.
String adresseComplete(String saisie) {
  final s = saisie.trim().replaceAll(RegExp(r'/+$'), '');
  if (RegExp(r'^https?://', caseSensitive: false).hasMatch(s)) return s;
  final surPlace = s.contains(':') || !s.contains('.') || RegExp(r'^[\d.]+$').hasMatch(s);
  return '${surPlace ? 'http' : 'https'}://$s';
}

/// Un numéro unique par vente (UUID v4) : si elle est envoyée deux fois, le serveur la reconnaît.
String nouvelleReference() {
  final h = Random.secure();
  final o = List.generate(16, (_) => h.nextInt(256));
  o[6] = (o[6] & 0x0f) | 0x40;
  o[8] = (o[8] & 0x3f) | 0x80;
  final t = o.map((b) => b.toRadixString(16).padLeft(2, '0')).join();
  return '${t.substring(0, 8)}-${t.substring(8, 12)}-${t.substring(12, 16)}-${t.substring(16, 20)}-${t.substring(20)}';
}
