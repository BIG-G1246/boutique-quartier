import 'package:material_ui/material_ui.dart';

/// La même palette que le site (public/css/palette.css).
abstract final class Couleurs {
  static const nuit900 = Color(0xFF050F38);
  static const nuit800 = Color(0xFF0A1F5C);
  static const nuit600 = Color(0xFF0B4BDB);
  static const nuit300 = Color(0xFFA8BDF0);
  static const nuit50 = Color(0xFFEFF5FF);
  static const azur = Color(0xFF1A9BFF);
  static const ambreTexte = Color(0xFF7D4C00);
  static const ambre50 = Color(0xFFFFF3DC);
  static const feuille = Color(0xFF1A7453);
  static const feuille50 = Color(0xFFE2F3EB);
  static const piment = Color(0xFFB8352B);
  static const piment50 = Color(0xFFFBE9E6);
  static const encre = Color(0xFF101A38);
  static const brume600 = Color(0xFF56617F);
  static const brume200 = Color(0xFFE0E7F2);
  static const brume50 = Color(0xFFF5F8FD);
}

ThemeData themeBoutique() {
  final bouton = RoundedRectangleBorder(borderRadius: BorderRadius.circular(12));
  const texteBouton = TextStyle(fontFamily: 'Onest', fontSize: 16, fontWeight: FontWeight.w600);

  return ThemeData(
    fontFamily: 'Onest',
    scaffoldBackgroundColor: Couleurs.brume50,
    colorScheme: ColorScheme.fromSeed(
      seedColor: Couleurs.nuit600,
      primary: Couleurs.nuit600,
      secondary: Couleurs.azur,
      error: Couleurs.piment,
      surface: Colors.white,
      onSurface: Couleurs.encre,
      onSurfaceVariant: Couleurs.brume600,
      outlineVariant: Couleurs.brume200,
    ),
    appBarTheme: const AppBarTheme(
      backgroundColor: Couleurs.nuit800,
      foregroundColor: Colors.white,
      titleTextStyle: TextStyle(fontFamily: 'Onest', fontSize: 20, fontWeight: FontWeight.w700, color: Colors.white),
    ),
    filledButtonTheme: FilledButtonThemeData(
      style: FilledButton.styleFrom(minimumSize: const Size(64, 52), shape: bouton, textStyle: texteBouton),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(minimumSize: const Size(64, 52), shape: bouton, textStyle: texteBouton),
    ),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: Colors.white,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: Couleurs.brume200),
      ),
    ),
    navigationBarTheme: NavigationBarThemeData(
      backgroundColor: Colors.white,
      indicatorColor: Couleurs.azur,
      iconTheme: WidgetStateProperty.resolveWith(
        (etats) => IconThemeData(color: etats.contains(WidgetState.selected) ? Couleurs.nuit900 : Couleurs.brume600),
      ),
    ),
    snackBarTheme: const SnackBarThemeData(behavior: SnackBarBehavior.floating, backgroundColor: Couleurs.nuit900),
  );
}

/// 12500 devient « 12 500 FCFA » (espaces insécables, pour ne pas couper le montant).
String fcfa(int montant) {
  final chiffres = montant.abs().toString().replaceAllMapped(RegExp(r'(?<=\d)(?=(\d{3})+$)'), (_) => '\u00A0');
  return '${montant < 0 ? '-' : ''}$chiffres\u00A0FCFA';
}

String dateCourte(DateTime d) {
  String deux(int n) => n.toString().padLeft(2, '0');
  return '${deux(d.day)}/${deux(d.month)}/${d.year} à ${deux(d.hour)}:${deux(d.minute)}';
}
