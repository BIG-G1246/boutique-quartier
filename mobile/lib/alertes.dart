import 'dart:convert';

import 'package:flutter/widgets.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:workmanager/workmanager.dart';

/// Numéro donné par GitHub à la fabrication (voir mobile.yml). Vide pour un essai sur un PC.
const versionApplication = String.fromEnvironment('VERSION');
const _publication = 'https://github.com/BIG-G1246/boutique-quartier/releases/download/application-mobile';
const adresseApk = '$_publication/Boutique-de-quartier.apk';

/// Montre une notification sur l'écran du téléphone.
abstract class Notifieur {
  Future<void> demanderPermission();
  Future<void> montrer(int id, String titre, String corps);
}

class NotifieurAndroid implements Notifieur {
  final _plugin = FlutterLocalNotificationsPlugin();

  Future<void> preparer() => _plugin.initialize(
    settings: const InitializationSettings(android: AndroidInitializationSettings('ic_cloche')),
  );

  /// Depuis Android 13, la personne doit accepter les notifications.
  @override
  Future<void> demanderPermission() async => _plugin
      .resolvePlatformSpecificImplementation<AndroidFlutterLocalNotificationsPlugin>()
      ?.requestNotificationsPermission();

  @override
  Future<void> montrer(int id, String titre, String corps) => _plugin.show(
    id: id,
    title: titre,
    body: corps,
    notificationDetails: NotificationDetails(
      android: AndroidNotificationDetails(
        'boutique',
        'Stock et mises à jour',
        importance: Importance.high,
        priority: Priority.high,
        color: const Color(0xFF0B4BDB),
        styleInformation: BigTextStyleInformation(corps),
      ),
    ),
  );
}

/// Prévient une seule fois par produit : quand il devient bas, puis quand il est épuisé.
/// S'il est réapprovisionné puis baisse de nouveau, il est signalé de nouveau.
Future<void> signalerStock(SharedPreferences memoire, List<dynamic> alertes, Notifieur? notifieur) async {
  await memoire.reload(); // la surveillance en arrière-plan a pu écrire entre-temps
  final vues = jsonDecode(memoire.getString('alertes_vues') ?? '{}') as Map<String, dynamic>;
  final neuves = [
    for (final a in alertes)
      if (vues['${a['id']}'] == null || (vues['${a['id']}'] == 'bas' && a['etat'] == 'epuise')) a,
  ];
  await memoire.setString('alertes_vues', jsonEncode({for (final a in alertes) '${a['id']}': a['etat']}));
  if (neuves.isEmpty) return;
  final seule = neuves.length == 1;
  final noms = [for (final a in neuves.take(5)) '${a['nom']} : ${a['detail']}', if (neuves.length > 5) '…'];
  await notifieur?.montrer(
    1,
    seule ? neuves.first['nom'] : '${neuves.length} produits à refaire',
    seule ? neuves.first['detail'] : noms.join('\n'),
  );
}

/// Rend le numéro de la nouvelle version, ou null si l'application est à jour. Demande à GitHub toutes les 6 heures.
Future<String?> chercherVersion(
  SharedPreferences memoire,
  http.Client client,
  Notifieur? notifieur, {
  String installee = versionApplication,
}) async {
  if (installee.isEmpty) return null;
  final maintenant = DateTime.now().millisecondsSinceEpoch;
  if (maintenant - (memoire.getInt('version_lue_le') ?? 0) > const Duration(hours: 6).inMilliseconds) {
    try {
      final r = await client.get(Uri.parse('$_publication/version.txt')).timeout(const Duration(seconds: 12));
      final lue = r.body.trim();
      if (r.statusCode == 200 && RegExp(r'^\d+(\.\d+)+$').hasMatch(lue)) {
        await memoire.setString('version_publiee', lue);
        await memoire.setInt('version_lue_le', maintenant);
      }
    } catch (_) {
      // Pas d'Internet : on garde la dernière réponse connue
    }
  }
  final publiee = memoire.getString('version_publiee');
  if (publiee == null || !plusRecente(publiee, installee)) return null;
  if (memoire.getString('version_signalee') != publiee) {
    await memoire.setString('version_signalee', publiee);
    await notifieur?.montrer(2, 'Nouvelle version disponible', 'Ouvre l\'application, puis touche la cloche pour la télécharger.');
  }
  return publiee;
}

bool plusRecente(String a, String b) {
  final x = a.split('.').map(int.parse).toList(), y = b.split('.').map(int.parse).toList();
  for (var i = 0; i < x.length || i < y.length; i++) {
    final ecart = (i < x.length ? x[i] : 0) - (i < y.length ? y[i] : 0);
    if (ecart != 0) return ecart > 0;
  }
  return false;
}

/// Android réveille l'application environ toutes les 15 minutes, même fermée.
Future<void> programmerSurveillance() async {
  await Workmanager().initialize(tacheDeFond);
  // Aucune condition de réseau : le Wi-Fi de la boutique peut fonctionner sans Internet
  await Workmanager().registerPeriodicTask(
    'surveillance',
    'surveillance',
    frequency: const Duration(minutes: 15),
    existingWorkPolicy: ExistingPeriodicWorkPolicy.update,
  );
}

@pragma('vm:entry-point')
void tacheDeFond() {
  Workmanager().executeTask((_, _) async {
    WidgetsFlutterBinding.ensureInitialized();
    final client = http.Client();
    try {
      final notifieur = NotifieurAndroid();
      await notifieur.preparer();
      await surveillerEnFond(await SharedPreferences.getInstance(), client, const FlutterSecureStorage(), notifieur);
    } catch (_) {
      // Boutique injoignable : prochain essai dans 15 minutes
    } finally {
      client.close();
    }
    return true;
  });
}

/// Lit seulement les alertes. Les ventes en attente restent à l'application ouverte, pour ne jamais les mélanger.
Future<void> surveillerEnFond(
  SharedPreferences memoire,
  http.Client client,
  FlutterSecureStorage coffre,
  Notifieur notifieur, {
  String installee = versionApplication,
}) async {
  await memoire.reload();
  final jeton = await coffre.read(key: 'jeton'), serveur = memoire.getString('serveur');
  if (jeton != null && serveur != null && memoire.getString('utilisateur') != null) {
    try {
      final r = await client
          .get(Uri.parse('$serveur/api/alertes'), headers: {'Accept': 'application/json', 'Authorization': 'Bearer $jeton'})
          .timeout(const Duration(seconds: 12));
      if (r.statusCode == 200) await signalerStock(memoire, jsonDecode(utf8.decode(r.bodyBytes)), notifieur);
    } catch (_) {
      // Le PC est éteint ou le téléphone est ailleurs
    }
  }
  await chercherVersion(memoire, client, notifieur, installee: installee);
}
