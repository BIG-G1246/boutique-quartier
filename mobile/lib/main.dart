import 'package:material_ui/material_ui.dart';

import 'alertes.dart';
import 'boutique.dart';
import 'ecrans/accueil.dart';
import 'ecrans/connexion.dart';
import 'theme.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final notifieur = NotifieurAndroid();
  final boutique = Boutique(notifieur: notifieur);
  try {
    await notifieur.preparer();
    await programmerSurveillance();
  } catch (_) {
    // Sans notifications, la boutique doit quand même s'ouvrir
  }
  await boutique.demarrer();
  runApp(Application(boutique));
}

class Application extends StatelessWidget {
  const Application(this.boutique, {super.key});
  final Boutique boutique;

  @override
  Widget build(BuildContext context) => MaterialApp(
    title: 'Boutique de quartier',
    debugShowCheckedModeBanner: false,
    theme: themeBoutique(),
    home: ListenableBuilder(
      listenable: boutique,
      builder: (_, _) => AnimatedSwitcher(
        duration: const Duration(milliseconds: 350),
        child: boutique.connecte ? Accueil(boutique) : Connexion(boutique),
      ),
    ),
  );
}
