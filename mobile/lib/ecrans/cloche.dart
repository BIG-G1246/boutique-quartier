import 'package:material_ui/material_ui.dart';
import 'package:url_launcher/url_launcher.dart';

import '../alertes.dart';
import '../boutique.dart';
import '../theme.dart';

/// La cloche en haut de l'écran, avec le nombre de choses à voir.
class Cloche extends StatelessWidget {
  const Cloche(this.b, {super.key});
  final Boutique b;

  @override
  Widget build(BuildContext context) {
    final n = b.aRefaire.length + (b.nouvelleVersion == null ? 0 : 1);
    return IconButton(
      tooltip: 'Notifications',
      onPressed: () => showModalBottomSheet<void>(
        context: context,
        showDragHandle: true,
        isScrollControlled: true,
        constraints: BoxConstraints(maxHeight: MediaQuery.sizeOf(context).height * .75),
        builder: (_) => ListenableBuilder(listenable: b, builder: (_, _) => _Panneau(b)),
      ),
      icon: Badge(
        isLabelVisible: n > 0,
        backgroundColor: Couleurs.piment,
        label: Text(n > 99 ? '99+' : '$n'),
        child: const Icon(Icons.notifications_outlined),
      ),
    );
  }
}

class _Panneau extends StatelessWidget {
  const _Panneau(this.b);
  final Boutique b;

  Future<void> _telecharger(BuildContext context) async {
    final message = ScaffoldMessenger.of(context);
    var ouvert = false;
    try {
      ouvert = await launchUrl(Uri.parse(adresseApk), mode: LaunchMode.externalApplication);
    } catch (_) {
      // Aucun navigateur sur ce téléphone
    }
    if (!ouvert) message.showSnackBar(const SnackBar(content: Text('Impossible d\'ouvrir le téléchargement.')));
  }

  @override
  Widget build(BuildContext context) {
    final produits = b.aRefaire;
    final version = b.nouvelleVersion;
    return ListView(
      shrinkWrap: true,
      padding: const EdgeInsets.fromLTRB(20, 0, 20, 28),
      children: [
        const Text('Notifications', style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700)),
        const SizedBox(height: 12),
        if (version != null)
          Container(
            padding: const EdgeInsets.all(16),
            margin: const EdgeInsets.only(bottom: 12),
            decoration: BoxDecoration(color: Couleurs.nuit50, borderRadius: BorderRadius.circular(14)),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Nouvelle version disponible ($version)', style: const TextStyle(fontWeight: FontWeight.w700)),
                const SizedBox(height: 4),
                Text(
                  b.attente.isEmpty
                      ? 'Télécharge le fichier, puis ouvre-le pour l\'installer.'
                      : 'Attends d\'abord que tes ventes soient envoyées (${b.attente.length}).',
                ),
                const SizedBox(height: 12),
                FilledButton.icon(
                  onPressed: b.attente.isEmpty ? () => _telecharger(context) : null,
                  icon: const Icon(Icons.download),
                  label: const Text('Télécharger'),
                ),
              ],
            ),
          ),
        if (produits.isEmpty && version == null)
          const Text('Tout est en ordre.', style: TextStyle(color: Couleurs.brume600)),
        for (final p in produits)
          Padding(
            padding: const EdgeInsets.symmetric(vertical: 10),
            child: Row(
              children: [
                Expanded(child: Text(p.nom, style: const TextStyle(fontSize: 16))),
                Text(
                  b.stockDe(p) == 0 ? 'Épuisé' : 'Reste ${b.stockDe(p)}',
                  style: TextStyle(
                    color: b.stockDe(p) == 0 ? Couleurs.piment : Couleurs.ambreTexte,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
      ],
    );
  }
}
