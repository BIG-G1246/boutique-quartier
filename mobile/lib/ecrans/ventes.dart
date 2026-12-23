import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'accueil.dart';
import 'ticket.dart';

class PageVentes extends StatelessWidget {
  const PageVentes(this.b, {super.key});
  final Boutique b;

  Future<void> _refusee(BuildContext context, Vente v) async {
    final choix = await showDialog<String>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Vente refusée'),
        content: Text('${v.refus}\n\nCorrige le stock sur le site puis réessaie, ou supprime cette vente du téléphone.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(c, 'supprimer'),
            child: const Text('Supprimer', style: TextStyle(color: Couleurs.piment)),
          ),
          TextButton(onPressed: () => Navigator.pop(c, 'reessayer'), child: const Text('Réessayer')),
        ],
      ),
    );
    if (choix == 'supprimer') await b.abandonner(v);
    if (choix == 'reessayer') await b.reessayer(v);
  }

  @override
  Widget build(BuildContext context) {
    final liste = [...b.attente.reversed, ...b.ventes];
    return RefreshIndicator(
      onRefresh: b.actualiser,
      child: liste.isEmpty
          ? ListView(children: const [Vide('Aucune vente pour le moment. Commence dans « Vendre ».')])
          : ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: liste.length,
              separatorBuilder: (_, _) => const SizedBox(height: 10),
              itemBuilder: (_, i) {
                final v = liste[i];
                final (texte, couleur, fond) = v.refus != null
                    ? ('Refusée', Couleurs.piment, Couleurs.piment50)
                    : v.id == null
                    ? ('En attente', Couleurs.ambreTexte, Couleurs.ambre50)
                    : v.annulee
                    ? ('Annulée', Couleurs.brume600, Couleurs.brume200)
                    : v.credit
                    ? ('Crédit', Couleurs.nuit600, Couleurs.nuit50)
                    : ('Payée', Couleurs.feuille, Couleurs.feuille50);
                return Material(
                  color: Colors.white,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(16),
                    side: const BorderSide(color: Couleurs.brume200),
                  ),
                  clipBehavior: Clip.antiAlias,
                  child: ListTile(
                    contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                    onTap: () => v.refus != null
                        ? _refusee(context, v)
                        : Navigator.push(context, MaterialPageRoute<void>(builder: (_) => PageTicket(b, v))),
                    title: Text(fcfa(v.total), style: const TextStyle(fontWeight: FontWeight.w700)),
                    subtitle: Text(
                      '${dateCourte(v.date)}\n${v.client ?? v.lignes.map((l) => l.nom).join(', ')}',
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    trailing: Etiquette(texte, couleur, fond),
                  ),
                );
              },
            ),
    );
  }
}

class Etiquette extends StatelessWidget {
  const Etiquette(this.texte, this.couleur, this.fond, {super.key});
  final String texte;
  final Color couleur, fond;

  @override
  Widget build(BuildContext context) => Container(
    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
    decoration: BoxDecoration(color: fond, borderRadius: BorderRadius.circular(8)),
    child: Text(texte, style: TextStyle(color: couleur, fontSize: 13, fontWeight: FontWeight.w600)),
  );
}
