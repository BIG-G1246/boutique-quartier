import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';

class Connexion extends StatefulWidget {
  const Connexion(this.boutique, {super.key});
  final Boutique boutique;

  @override
  State<Connexion> createState() => _ConnexionState();
}

class _ConnexionState extends State<Connexion> {
  late final _serveur = TextEditingController(text: widget.boutique.serveur);
  final _email = TextEditingController(), _motDePasse = TextEditingController();
  bool _cache = true, _occupe = false;
  String? _erreur;

  @override
  void dispose() {
    _serveur.dispose();
    _email.dispose();
    _motDePasse.dispose();
    super.dispose();
  }

  Future<void> _connecter() async {
    if (_occupe) return;
    if ([_serveur, _email, _motDePasse].any((c) => c.text.trim().isEmpty)) {
      setState(() => _erreur = 'Remplis les trois cases.');
      return;
    }
    setState(() {
      _occupe = true;
      _erreur = null;
    });
    try {
      await widget.boutique.connecter(_serveur.text, _email.text, _motDePasse.text);
    } catch (e) {
      _erreur = '$e';
    }
    if (mounted) setState(() => _occupe = false);
  }

  @override
  Widget build(BuildContext context) => Scaffold(
    backgroundColor: Couleurs.nuit800,
    body: SafeArea(
      child: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 420),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Align(
                  alignment: Alignment.centerLeft,
                  child: Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(24)),
                    child: Image.asset('assets/images/logo.png', height: 88),
                  ),
                ),
                const SizedBox(height: 20),
                const Text(
                  'Ta boutique dans ta poche',
                  style: TextStyle(color: Colors.white, fontSize: 28, height: 1.15, fontWeight: FontWeight.w700),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Connecte-toi avec le même compte que sur le site.',
                  style: TextStyle(color: Couleurs.nuit300, fontSize: 16),
                ),
                const SizedBox(height: 28),
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(20)),
                  child: AutofillGroup(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      children: [
                        TextField(
                          controller: _serveur,
                          keyboardType: TextInputType.url,
                          autocorrect: false,
                          decoration: const InputDecoration(
                            labelText: 'Adresse de la boutique',
                            hintText: 'ma-boutique.alwaysdata.net',
                          ),
                        ),
                        const SizedBox(height: 16),
                        TextField(
                          controller: _email,
                          keyboardType: TextInputType.emailAddress,
                          autocorrect: false,
                          autofillHints: const [AutofillHints.email],
                          decoration: const InputDecoration(labelText: 'E-mail'),
                        ),
                        const SizedBox(height: 16),
                        TextField(
                          controller: _motDePasse,
                          obscureText: _cache,
                          autofillHints: const [AutofillHints.password],
                          onSubmitted: (_) => _connecter(),
                          decoration: InputDecoration(
                            labelText: 'Mot de passe',
                            suffixIcon: IconButton(
                              tooltip: _cache ? 'Afficher le mot de passe' : 'Masquer le mot de passe',
                              icon: Icon(_cache ? Icons.visibility_outlined : Icons.visibility_off_outlined),
                              onPressed: () => setState(() => _cache = !_cache),
                            ),
                          ),
                        ),
                        if (_erreur != null) ...[
                          const SizedBox(height: 16),
                          Text(_erreur!, style: const TextStyle(color: Couleurs.piment, fontWeight: FontWeight.w600)),
                        ],
                        const SizedBox(height: 20),
                        FilledButton(
                          onPressed: _occupe ? null : _connecter,
                          child: Text(_occupe ? 'Connexion en cours…' : 'Se connecter'),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    ),
  );
}
