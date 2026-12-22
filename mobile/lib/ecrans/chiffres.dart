import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'accueil.dart';

/// Réservé au gérant : le serveur n'envoie pas ces chiffres au vendeur.
class PageChiffres extends StatelessWidget {
  const PageChiffres(this.b, {super.key});
  final Boutique b;

  @override
  Widget build(BuildContext context) {
    final c = b.chiffres;
    final bas = [
      for (final p in b.produits)
        if (p.stockBas) p,
    ];

    Widget ligne(String titre, int montant, [Color? couleur]) => Padding(
      padding: const EdgeInsets.symmetric(vertical: 12),
      child: Row(
        children: [
          Expanded(child: Text(titre, style: const TextStyle(fontSize: 16))),
          Text(fcfa(montant), style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: couleur)),
        ],
      ),
    );

    return RefreshIndicator(
      onRefresh: b.actualiser,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          if (c == null)
            const Vide('Les chiffres arrivent dès que le téléphone joint la boutique.')
          else ...[
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(color: Couleurs.nuit800, borderRadius: BorderRadius.circular(20)),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Ventes du jour', style: TextStyle(color: Couleurs.nuit300, fontSize: 16)),
                  const SizedBox(height: 4),
                  TweenAnimationBuilder<double>(
                    tween: Tween(begin: 0, end: (c['jour'] as int).toDouble()),
                    duration: const Duration(milliseconds: 700),
                    curve: Curves.easeOutCubic,
                    builder: (_, v, _) => Text(
                      fcfa(v.round()),
                      style: const TextStyle(color: Colors.white, fontSize: 34, fontWeight: FontWeight.w700),
                    ),
                  ),
                  Text(
                    c['nb_jour'] == 1 ? '1 ticket' : '${c['nb_jour']} tickets',
                    style: const TextStyle(color: Couleurs.mangue, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 12),
            ligne('Ventes du mois', c['mois']),
            const Divider(height: 1),
            ligne('Bénéfice du mois', c['benefice'], Couleurs.feuille),
            const Divider(height: 1),
            ligne('Dettes à recevoir', b.clients.fold(0, (s, x) => s + x.dette), Couleurs.piment),
          ],
          const SizedBox(height: 24),
          const Text('Stock à refaire', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
          const SizedBox(height: 8),
          if (bas.isEmpty) const Text('Tout est en ordre.', style: TextStyle(color: Couleurs.brume600)),
          for (final p in bas)
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 8),
              child: Row(
                children: [
                  Expanded(child: Text(p.nom)),
                  Text(
                    b.stockDe(p) == 0 ? 'Épuisé' : 'Reste ${b.stockDe(p)}',
                    style: const TextStyle(color: Couleurs.piment, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}
