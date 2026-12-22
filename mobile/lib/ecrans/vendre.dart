import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

import '../boutique.dart';
import '../theme.dart';
import 'accueil.dart';
import 'panier.dart';

class PageVendre extends StatefulWidget {
  const PageVendre(this.boutique, {super.key});
  final Boutique boutique;

  @override
  State<PageVendre> createState() => _PageVendreState();
}

class _PageVendreState extends State<PageVendre> {
  String _cherche = '';
  String? _categorie;

  @override
  Widget build(BuildContext context) {
    final b = widget.boutique;
    final categories = {for (final p in b.produits) p.categorie}.toList()..sort();
    final liste = [
      for (final p in b.produits)
        if ((_categorie == null || p.categorie == _categorie) && p.nom.toLowerCase().contains(_cherche)) p,
    ];

    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
          child: TextField(
            onChanged: (t) => setState(() => _cherche = t.trim().toLowerCase()),
            decoration: const InputDecoration(hintText: 'Chercher un produit', prefixIcon: Icon(Icons.search)),
          ),
        ),
        SizedBox(
          height: 48,
          child: ListView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 16),
            children: [
              for (final c in <String?>[null, ...categories])
                Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: Text(c ?? 'Tout'),
                    selected: _categorie == c,
                    showCheckmark: false,
                    selectedColor: Couleurs.nuit600,
                    backgroundColor: Colors.white,
                    labelStyle: TextStyle(
                      fontFamily: 'Onest',
                      fontWeight: FontWeight.w600,
                      color: _categorie == c ? Colors.white : Couleurs.encre,
                    ),
                    onSelected: (_) => setState(() => _categorie = c),
                  ),
                ),
            ],
          ),
        ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: b.actualiser,
            child: liste.isEmpty
                ? ListView(
                    children: [
                      Vide(b.produits.isEmpty ? 'Ajoute tes produits sur le site, ils apparaîtront ici.' : 'Aucun produit trouvé.'),
                    ],
                  )
                : GridView.builder(
                    padding: const EdgeInsets.all(16),
                    gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
                      maxCrossAxisExtent: 210,
                      mainAxisExtent: 216,
                      crossAxisSpacing: 12,
                      mainAxisSpacing: 12,
                    ),
                    itemCount: liste.length,
                    itemBuilder: (_, i) => CarteProduit(b, liste[i]),
                  ),
          ),
        ),
        AnimatedSize(
          duration: const Duration(milliseconds: 250),
          curve: Curves.easeOutCubic,
          child: b.panier.isEmpty
              ? const SizedBox(width: double.infinity)
              : Padding(
                  padding: const EdgeInsets.fromLTRB(16, 8, 16, 12),
                  child: FilledButton(
                    style: FilledButton.styleFrom(
                      backgroundColor: Couleurs.mangue,
                      foregroundColor: Couleurs.nuit900,
                      minimumSize: const Size.fromHeight(56),
                    ),
                    onPressed: () => ouvrirPanier(context, b),
                    child: Row(
                      children: [
                        const Icon(Icons.shopping_basket_outlined),
                        const SizedBox(width: 10),
                        Expanded(child: Text('Voir le panier (${b.articles})')),
                        Text(fcfa(b.total), style: const TextStyle(fontWeight: FontWeight.w700)),
                      ],
                    ),
                  ),
                ),
        ),
      ],
    );
  }
}

class CarteProduit extends StatelessWidget {
  const CarteProduit(this.b, this.p, {super.key});
  final Boutique b;
  final Produit p;

  @override
  Widget build(BuildContext context) {
    final q = b.panier[p.id] ?? 0;
    final stock = b.stockDe(p);
    final epuise = stock == 0;
    const sansPhoto = ColoredBox(
      color: Couleurs.nuit50,
      child: Center(child: Icon(Icons.shopping_bag_outlined, size: 36, color: Couleurs.nuit300)),
    );

    return AnimatedContainer(
      duration: const Duration(milliseconds: 180),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: q > 0 ? Couleurs.nuit600 : Couleurs.brume200, width: q > 0 ? 2 : 1),
      ),
      clipBehavior: Clip.antiAlias,
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: epuise
              ? null
              : () {
                  HapticFeedback.selectionClick();
                  b.changer(p, 1);
                },
          child: Opacity(
            opacity: epuise ? .5 : 1,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Expanded(
                  child: Stack(
                    fit: StackFit.expand,
                    children: [
                      p.photo == null
                          ? sansPhoto
                          : CachedNetworkImage(
                              imageUrl: '${b.serveur}/${p.photo}',
                              fit: BoxFit.cover,
                              memCacheWidth: 420,
                              placeholder: (_, _) => sansPhoto,
                              errorWidget: (_, _, _) => sansPhoto,
                            ),
                      Positioned(
                        top: 8,
                        right: 8,
                        child: AnimatedScale(
                          scale: q > 0 ? 1 : 0,
                          duration: const Duration(milliseconds: 200),
                          curve: Curves.easeOutBack,
                          child: CircleAvatar(
                            radius: 16,
                            backgroundColor: Couleurs.nuit600,
                            child: Text('$q', style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w700)),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.fromLTRB(12, 10, 12, 12),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(p.nom, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontWeight: FontWeight.w600)),
                      const SizedBox(height: 2),
                      Text(fcfa(p.prix), style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: Couleurs.nuit600)),
                      Text(
                        epuise ? 'Épuisé' : 'Reste $stock',
                        style: TextStyle(fontSize: 13, color: epuise || p.stockBas ? Couleurs.piment : Couleurs.brume600),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
