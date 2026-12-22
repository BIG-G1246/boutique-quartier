import 'package:material_ui/material_ui.dart';

/// La même palette que le site (public/css/palette.css).
abstract final class Couleurs {
  static const nuit900 = Color(0xFF0A1440);
  static const nuit800 = Color(0xFF121F58);
  static const nuit600 = Color(0xFF22379A);
  static const nuit300 = Color(0xFFA9B5E3);
  static const nuit50 = Color(0xFFF0F3FC);
  static const mangue = Color(0xFFFFBD2E);
  static const mangueTexte = Color(0xFF855000);
  static const mangue50 = Color(0xFFFFF3D6);
  static const feuille = Color(0xFF1A7453);
  static const feuille50 = Color(0xFFE2F3EB);
  static const piment = Color(0xFFB8352B);
  static const piment50 = Color(0xFFFBE9E6);
  static const encre = Color(0xFF151C38);
  static const brume600 = Color(0xFF59617F);
  static const brume200 = Color(0xFFE4E7F0);
  static const brume50 = Color(0xFFF6F7FB);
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
      secondary: Couleurs.mangue,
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
    navigationBarTheme: const NavigationBarThemeData(
      backgroundColor: Colors.white,
      indicatorColor: Couleurs.mangue,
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
