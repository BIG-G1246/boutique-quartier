import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'accueil.dart';
import 'ventes.dart';

class PageClients extends StatelessWidget {
  const PageClients(this.b, {super.key});
  final Boutique b;

  Future<void> _ouvrir(BuildContext context, Widget formulaire) async {
    final message = await showModalBottomSheet<String>(
      context: context,
      isScrollControlled: true,
      showDragHandle: true,
      backgroundColor: Colors.white,
      builder: (_) => formulaire,
    );
    if (message != null && context.mounted) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(message)));
    }
  }

  @override
  Widget build(BuildContext context) {
    final liste = [...b.clients]..sort((x, y) => y.dette.compareTo(x.dette));
    final total = liste.fold(0, (s, c) => s + c.dette);

    return RefreshIndicator(
      onRefresh: b.actualiser,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Dettes à recevoir', style: TextStyle(color: Couleurs.brume600)),
                    Text(fcfa(total), style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w700)),
                  ],
                ),
              ),
              FilledButton.icon(
                onPressed: () => _ouvrir(context, NouveauClient(b)),
                icon: const Icon(Icons.person_add_alt),
                label: const Text('Ajouter'),
              ),
            ],
          ),
          const SizedBox(height: 16),
          if (liste.isEmpty) const Vide('Ajoute un client pour pouvoir lui vendre à crédit.'),
          for (final c in liste)
            Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Material(
                color: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(16),
                  side: const BorderSide(color: Couleurs.brume200),
                ),
                clipBehavior: Clip.antiAlias,
                child: ListTile(
                  contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                  title: Text(c.nom, style: const TextStyle(fontWeight: FontWeight.w600)),
                  subtitle: Text(c.telephone ?? 'Pas de téléphone'),
                  trailing: c.dette > 0
                      ? Etiquette('Doit ${fcfa(c.dette)}', Couleurs.piment, Couleurs.piment50)
                      : const Etiquette('À jour', Couleurs.feuille, Couleurs.feuille50),
                  onTap: c.dette > 0 ? () => _ouvrir(context, Encaisser(b, c)) : null,
                ),
              ),
            ),
        ],
      ),
    );
  }
}

/// Le cadre commun des deux petits formulaires : titre, erreur, bouton.
class _Feuille extends StatefulWidget {
  const _Feuille({required this.titre, required this.bouton, required this.champs, required this.envoyer});
  final String titre, bouton;
  final List<Widget> champs;
  final Future<String> Function() envoyer;

  @override
  State<_Feuille> createState() => _FeuilleState();
}

class _FeuilleState extends State<_Feuille> {
  bool _occupe = false;
  String? _erreur;

  Future<void> _envoyer() async {
    setState(() {
      _occupe = true;
      _erreur = null;
    });
    try {
      final message = await widget.envoyer();
      if (mounted) Navigator.pop(context, message);
    } catch (e) {
      if (mounted) {
        setState(() {
          _occupe = false;
          _erreur = '$e';
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) => SingleChildScrollView(
    padding: EdgeInsets.fromLTRB(20, 0, 20, 24 + MediaQuery.viewInsetsOf(context).bottom),
    child: Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Text(widget.titre, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w700)),
        const SizedBox(height: 20),
        for (final c in widget.champs) Padding(padding: const EdgeInsets.only(bottom: 16), child: c),
        if (_erreur != null)
          Padding(
            padding: const EdgeInsets.only(bottom: 16),
            child: Text(_erreur!, style: const TextStyle(color: Couleurs.piment, fontWeight: FontWeight.w600)),
          ),
        FilledButton(onPressed: _occupe ? null : _envoyer, child: Text(_occupe ? 'Enregistrement…' : widget.bouton)),
      ],
    ),
  );
}

class NouveauClient extends StatefulWidget {
  const NouveauClient(this.b, {super.key});
  final Boutique b;

  @override
  State<NouveauClient> createState() => _NouveauClientState();
}

class _NouveauClientState extends State<NouveauClient> {
  final _nom = TextEditingController(), _telephone = TextEditingController();

  @override
  void dispose() {
    _nom.dispose();
    _telephone.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) => _Feuille(
    titre: 'Nouveau client',
    bouton: 'Ajouter le client',
    champs: [
      TextField(
        controller: _nom,
        autofocus: true,
        textCapitalization: TextCapitalization.words,
        decoration: const InputDecoration(labelText: 'Nom'),
      ),
      TextField(
        controller: _telephone,
        keyboardType: TextInputType.phone,
        decoration: const InputDecoration(labelText: 'Téléphone (facultatif)'),
      ),
    ],
    envoyer: () async {
      if (_nom.text.trim().isEmpty) throw Refus('Écris le nom du client.');
      await widget.b.ajouterClient(_nom.text, _telephone.text);
      return 'Client ajouté.';
    },
  );
}

class Encaisser extends StatefulWidget {
  const Encaisser(this.b, this.c, {super.key});
  final Boutique b;
  final Client c;

  @override
  State<Encaisser> createState() => _EncaisserState();
}

class _EncaisserState extends State<Encaisser> {
  final _montant = TextEditingController();
  String _mode = 'especes';

  @override
  void dispose() {
    _montant.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) => _Feuille(
    titre: '${widget.c.nom} doit ${fcfa(widget.c.dette)}',
    bouton: 'Encaisser',
    champs: [
      TextField(
        controller: _montant,
        autofocus: true,
        keyboardType: TextInputType.number,
        inputFormatters: [FilteringTextInputFormatter.digitsOnly],
        decoration: InputDecoration(
          labelText: 'Montant reçu en FCFA',
          suffixIcon: TextButton(onPressed: () => _montant.text = '${widget.c.dette}', child: const Text('Tout')),
        ),
      ),
      DropdownButtonFormField<String>(
        initialValue: _mode,
        decoration: const InputDecoration(labelText: 'Payé par'),
        items: const [
          DropdownMenuItem(value: 'especes', child: Text('Espèces')),
          DropdownMenuItem(value: 'mtn_momo', child: Text('MTN MoMo')),
          DropdownMenuItem(value: 'airtel_money', child: Text('Airtel Money')),
        ],
        onChanged: (m) => _mode = m!,
      ),
    ],
    envoyer: () async {
      final m = int.tryParse(_montant.text) ?? 0;
      if (m <= 0) throw Refus('Écris le montant reçu.');
      await widget.b.encaisser(widget.c, m, _mode);
      return 'Paiement de ${fcfa(m)} enregistré.';
    },
  );
}
