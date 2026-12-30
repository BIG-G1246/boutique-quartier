import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'chiffres.dart';
import 'clients.dart';
import 'cloche.dart';
import 'vendre.dart';
import 'ventes.dart';

class Accueil extends StatefulWidget {
  const Accueil(this.boutique, {super.key});
  final Boutique boutique;

  @override
  State<Accueil> createState() => _AccueilState();
}

class _AccueilState extends State<Accueil> {
  int _page = 0;

  @override
  void initState() {
    super.initState();
    widget.boutique.notifieur?.demanderPermission();
  }

  Future<void> _quitter() async {
    final b = widget.boutique;
    final n = b.attente.length;
    final oui = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Se déconnecter ?'),
        content: Text(
          n == 0
              ? 'Il faudra du réseau pour te reconnecter.'
              : 'Des ventes ne sont pas encore envoyées ($n). Elles restent sur ce téléphone et partiront quand la même personne se reconnectera.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Rester')),
          TextButton(onPressed: () => Navigator.pop(c, true), child: const Text('Se déconnecter')),
        ],
      ),
    );
    if (oui == true) await b.deconnecter();
  }

  @override
  Widget build(BuildContext context) {
    final b = widget.boutique;
    final nb = b.attente.length;
    final pages = [
      ('Vendre', Icons.storefront_outlined, PageVendre(b)),
      ('Ventes', Icons.receipt_long_outlined, PageVentes(b)),
      ('Clients', Icons.people_outline, PageClients(b)),
      if (b.gerant) ('Chiffres', Icons.insights_outlined, PageChiffres(b)),
    ];

    return Scaffold(
      appBar: AppBar(
        title: Text(_page == 0 ? b.nom : pages[_page].$1),
        actions: [
          Cloche(b),
          IconButton(tooltip: 'Se déconnecter', onPressed: _quitter, icon: const Icon(Icons.logout)),
        ],
      ),
      body: Column(
        children: [
          AnimatedSize(
            duration: const Duration(milliseconds: 250),
            child: b.enLigne
                ? const SizedBox(width: double.infinity)
                : Container(
                    width: double.infinity,
                    color: Couleurs.ambre50,
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                    child: Text(
                      nb == 0
                          ? 'Hors ligne. Tu peux continuer à vendre.'
                          : 'Hors ligne. Ventes gardées sur le téléphone : $nb.',
                      style: const TextStyle(color: Couleurs.ambreTexte, fontWeight: FontWeight.w600),
                    ),
                  ),
          ),
          Expanded(child: IndexedStack(index: _page, children: [for (final p in pages) p.$3])),
        ],
      ),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _page,
        onDestinationSelected: (i) => setState(() => _page = i),
        destinations: [
          for (final p in pages)
            NavigationDestination(
              label: p.$1,
              icon: Badge(isLabelVisible: p.$1 == 'Ventes' && nb > 0, label: Text('$nb'), child: Icon(p.$2)),
            ),
        ],
      ),
    );
  }
}

/// Un message quand une liste est vide.
class Vide extends StatelessWidget {
  const Vide(this.texte, {super.key});
  final String texte;

  @override
  Widget build(BuildContext context) => Padding(
    padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 64),
    child: Text(
      texte,
      textAlign: TextAlign.center,
      style: const TextStyle(color: Couleurs.brume600, fontSize: 16),
    ),
  );
}
