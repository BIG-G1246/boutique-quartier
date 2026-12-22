import 'package:flutter/services.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:printing/printing.dart';

import 'boutique.dart';
import 'theme.dart';

/// Fabrique le ticket en PDF, à la largeur d'une imprimante de caisse (80 mm).
Future<Uint8List> ticketPdf(Boutique b, Vente v) async {
  final normal = pw.Font.ttf(await rootBundle.load('assets/polices/Onest_400Regular.ttf'));
  final gras = pw.Font.ttf(await rootBundle.load('assets/polices/Onest_700Bold.ttf'));
  final doc = pw.Document(theme: pw.ThemeData.withFont(base: normal, bold: gras));
  final fort = pw.TextStyle(fontWeight: pw.FontWeight.bold);

  pw.Widget rangee(String a, String z, [pw.TextStyle? style]) => pw.Row(
    crossAxisAlignment: pw.CrossAxisAlignment.start,
    children: [
      pw.Expanded(child: pw.Text(a, style: style)),
      pw.SizedBox(width: 6),
      pw.Text(z, style: style),
    ],
  );

  doc.addPage(
    pw.Page(
      pageFormat: PdfPageFormat.roll80.copyWith(
        marginLeft: 5 * PdfPageFormat.mm,
        marginRight: 5 * PdfPageFormat.mm,
        marginTop: 5 * PdfPageFormat.mm,
        marginBottom: 5 * PdfPageFormat.mm,
      ),
      build: (_) => pw.DefaultTextStyle.merge(
        style: const pw.TextStyle(fontSize: 9),
        child: pw.Column(
          crossAxisAlignment: pw.CrossAxisAlignment.stretch,
          children: [
            pw.Text(b.nom, style: fort.copyWith(fontSize: 14), textAlign: pw.TextAlign.center),
            for (final t in [b.adresse, b.telephone])
              if (t != null && t.isNotEmpty) pw.Text(t, textAlign: pw.TextAlign.center),
            pw.SizedBox(height: 8),
            pw.Text(v.id != null ? 'Ticket n° ${v.id}' : 'Ticket provisoire ${v.reference!.substring(0, 8)}', style: fort),
            pw.Text(dateCourte(v.date)),
            pw.Text('Servi par ${v.vendeur}'),
            pw.Divider(borderStyle: pw.BorderStyle.dashed),
            for (final l in v.lignes) ...[
              rangee(l.nom, fcfa(l.total), fort),
              pw.Text('${l.quantite} x ${fcfa(l.prix)}'),
              pw.SizedBox(height: 4),
            ],
            pw.Divider(borderStyle: pw.BorderStyle.dashed),
            rangee('Total', fcfa(v.total), fort.copyWith(fontSize: 13)),
            pw.SizedBox(height: 4),
            pw.Text(v.credit ? 'À crédit : ${v.client}' : 'Payé comptant', style: fort),
            pw.SizedBox(height: 10),
            pw.Text('Merci et à bientôt !', textAlign: pw.TextAlign.center),
          ],
        ),
      ),
    ),
  );
  return doc.save();
}

Future<void> imprimerTicket(Boutique b, Vente v) =>
    Printing.layoutPdf(name: 'ticket', format: PdfPageFormat.roll80, onLayout: (_) => ticketPdf(b, v));

Future<void> partagerTicket(Boutique b, Vente v) async =>
    Printing.sharePdf(bytes: await ticketPdf(b, v), filename: 'ticket-${v.id ?? v.reference!.substring(0, 8)}.pdf');
