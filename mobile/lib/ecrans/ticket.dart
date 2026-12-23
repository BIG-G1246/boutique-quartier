import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import '../ticket.dart';

class PageTicket extends StatelessWidget {
  const PageTicket(this.b, this.v, {this.nouvelle = false, super.key});
  final Boutique b;
  final Vente v;
  final bool nouvelle;

  Future<void> _faire(BuildContext context, Future<void> Function(Boutique, Vente) action) async {
    try {
      await action(b, v);
    } catch (_) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Le ticket n\'a pas pu s\'ouvrir. Vérifie qu\'une imprimante est installée.')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    const fort = TextStyle(fontWeight: FontWeight.w700);
    return Scaffold(
      appBar: AppBar(title: Text(nouvelle ? 'Vente enregistrée' : 'Ticket')),
      body: ListenableBuilder(
        listenable: b,
        builder: (_, _) => ListView(
          padding: const EdgeInsets.all(20),
          children: [
            if (v.id == null)
              Container(
                margin: const EdgeInsets.only(bottom: 16),
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(color: Couleurs.ambre50, borderRadius: BorderRadius.circular(12)),
                child: const Text(
                  'Vente gardée sur le téléphone. Elle partira toute seule au retour du réseau.',
                  style: TextStyle(color: Couleurs.ambreTexte, fontWeight: FontWeight.w600),
                ),
              ),
            // Le ticket se déroule comme à la sortie de l'imprimante
            TweenAnimationBuilder<double>(
              tween: Tween(begin: nouvelle && !MediaQuery.disableAnimationsOf(context) ? 0 : 1, end: 1),
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeOutCubic,
              builder: (_, t, enfant) => ClipRect(
                child: Align(alignment: Alignment.bottomCenter, heightFactor: t, child: enfant),
              ),
              child: Center(
                child: Container(
                  constraints: const BoxConstraints(maxWidth: 340),
                  padding: const EdgeInsets.all(22),
                  decoration: BoxDecoration(color: Colors.white, border: Border.all(color: Couleurs.brume200)),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Text(b.nom, textAlign: TextAlign.center, style: fort.copyWith(fontSize: 20)),
                      for (final t in [b.adresse, b.telephone])
                        if (t != null && t.isNotEmpty) Text(t, textAlign: TextAlign.center),
                      const SizedBox(height: 14),
                      Text(v.id == null ? 'Ticket provisoire' : 'Ticket n° ${v.id}', style: fort),
                      Text(dateCourte(v.date)),
                      Text('Servi par ${v.vendeur}'),
                      const Divider(height: 28),
                      for (final l in v.lignes)
                        Padding(
                          padding: const EdgeInsets.only(bottom: 10),
                          child: Row(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(l.nom, style: const TextStyle(fontWeight: FontWeight.w600)),
                                    Text('${l.quantite} x ${fcfa(l.prix)}', style: const TextStyle(color: Couleurs.brume600)),
                                  ],
                                ),
                              ),
                              Text(fcfa(l.total)),
                            ],
                          ),
                        ),
                      const Divider(height: 18),
                      Row(
                        children: [
                          Expanded(child: Text('Total', style: fort.copyWith(fontSize: 18))),
                          Text(fcfa(v.total), style: fort.copyWith(fontSize: 18)),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(v.paiement, style: v.annulee ? fort.copyWith(color: Couleurs.piment) : null),
                    ],
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
      bottomNavigationBar: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Row(
                children: [
                  Expanded(
                    child: FilledButton.icon(
                      onPressed: () => _faire(context, imprimerTicket),
                      icon: const Icon(Icons.print_outlined),
                      label: const Text('Imprimer'),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: () => _faire(context, partagerTicket),
                      icon: const Icon(Icons.share_outlined),
                      label: const Text('Partager'),
                    ),
                  ),
                ],
              ),
              if (nouvelle)
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Faire une autre vente')),
            ],
          ),
        ),
      ),
    );
  }
}
