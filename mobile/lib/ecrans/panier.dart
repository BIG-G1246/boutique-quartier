import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'ticket.dart';

Future<void> ouvrirPanier(BuildContext context, Boutique b) async {
  final vente = await showModalBottomSheet<Vente>(
    context: context,
    isScrollControlled: true,
    useSafeArea: true,
    showDragHandle: true,
    backgroundColor: Colors.white,
    builder: (_) => Panier(b),
  );
  if (vente != null && context.mounted) {
    await Navigator.push(context, MaterialPageRoute<void>(builder: (_) => PageTicket(b, vente, nouvelle: true)));
  }
}

class Panier extends StatefulWidget {
  const Panier(this.b, {super.key});
  final Boutique b;

  @override
  State<Panier> createState() => _PanierState();
}

class _PanierState extends State<Panier> {
  bool _credit = false, _occupe = false;
  String _mode = 'especes';
  int? _client;
  String? _erreur;

  Future<void> _valider() async {
    final b = widget.b;
    if (_occupe || b.panier.isEmpty) return;
    if (_credit && _client == null) {
      setState(() => _erreur = 'Choisis le client qui prend à crédit.');
      return;
    }
    setState(() {
      _occupe = true;
      _erreur = null;
    });
    try {
      final v = await b.vendre(aCredit: _credit ? b.clients.firstWhere((c) => c.id == _client) : null, mode: _mode);
      if (mounted) Navigator.pop(context, v);
    } catch (e) {
      await b.actualiser(); // le stock a pu changer
      if (mounted) {
        setState(() {
          _occupe = false;
          _erreur = '$e';
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final b = widget.b;
    return ListenableBuilder(
      listenable: b,
      builder: (_, _) => SingleChildScrollView(
        padding: EdgeInsets.fromLTRB(20, 0, 20, 20 + MediaQuery.viewInsetsOf(context).bottom),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text('Panier', style: TextStyle(fontSize: 22, fontWeight: FontWeight.w700)),
            const SizedBox(height: 12),
            for (final (p, q) in b.contenu)
              Padding(
                padding: const EdgeInsets.symmetric(vertical: 6),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(p.nom, style: const TextStyle(fontWeight: FontWeight.w600)),
                          Text(fcfa(p.prix * q), style: const TextStyle(color: Couleurs.brume600)),
                        ],
                      ),
                    ),
                    IconButton.outlined(
                      tooltip: 'Enlever un ${p.nom}',
                      onPressed: _occupe ? null : () => b.changer(p, -1),
                      icon: const Icon(Icons.remove),
                    ),
                    SizedBox(
                      width: 40,
                      child: Text('$q', textAlign: TextAlign.center, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
                    ),
                    IconButton.outlined(
                      tooltip: 'Ajouter un ${p.nom}',
                      onPressed: _occupe || q >= b.stockDe(p) ? null : () => b.changer(p, 1),
                      icon: const Icon(Icons.add),
                    ),
                  ],
                ),
              ),
            const Divider(height: 28),
            SegmentedButton<bool>(
              segments: const [
                ButtonSegment(value: false, label: Text('Comptant')),
                ButtonSegment(value: true, label: Text('À crédit')),
              ],
              selected: {_credit},
              onSelectionChanged: (s) => setState(() => _credit = s.first),
            ),
            if (_credit) ...[
              const SizedBox(height: 16),
              DropdownButtonFormField<int>(
                initialValue: _client,
                isExpanded: true,
                decoration: const InputDecoration(labelText: 'Client'),
                items: [
                  for (final c in b.clients)
                    DropdownMenuItem(value: c.id, child: Text(c.dette > 0 ? '${c.nom} (doit ${fcfa(c.dette)})' : c.nom)),
                ],
                onChanged: (id) => setState(() => _client = id),
              ),
            ],
            if (!_credit) ...[
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                initialValue: _mode,
                isExpanded: true,
                decoration: const InputDecoration(labelText: 'Payé avec'),
                items: [for (final m in modesPaiement.entries) DropdownMenuItem(value: m.key, child: Text(m.value))],
                onChanged: (m) => setState(() => _mode = m!),
              ),
            ],
            if (_erreur != null) ...[
              const SizedBox(height: 16),
              Text(_erreur!, style: const TextStyle(color: Couleurs.piment, fontWeight: FontWeight.w600)),
            ],
            const SizedBox(height: 20),
            Row(
              children: [
                const Expanded(child: Text('Total', style: TextStyle(fontSize: 18))),
                Text(fcfa(b.total), style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w700)),
              ],
            ),
            const SizedBox(height: 16),
            FilledButton(
              onPressed: _occupe || b.panier.isEmpty ? null : _valider,
              child: Text(_occupe ? 'Enregistrement…' : 'Confirmer la vente'),
            ),
          ],
        ),
      ),
    );
  }
}
