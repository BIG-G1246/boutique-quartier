<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['nom', 'categorie', 'prix_achat', 'prix_vente', 'stock', 'seuil_alerte', 'photo', 'actif', 'fournisseur_id'];

    protected $casts = ['actif' => 'boolean'];

    public const CATEGORIES = [
        'boissons'        => 'Boissons',
        'alimentaire'     => 'Produits alimentaires',
        'hygiene'         => 'Hygiène et entretien',
        'petits_articles' => 'Épicerie et petits articles',
        'autres'          => 'Autres',
    ];

    protected static function booted(): void
    {
        // Tout nouveau produit commence son historique avec son stock de départ
        static::created(function (Produit $produit) {
            if ($produit->stock > 0) {
                $produit->mouvements()->create([
                    'user_id'     => auth()->id(),
                    'type'        => 'initial',
                    'quantite'    => $produit->stock,
                    'stock_apres' => $produit->stock,
                    'prix_achat'  => $produit->prix_achat,
                ]);
            }
        });
    }

    // Seule porte d'entrée pour changer le stock : le stock et son historique bougent ensemble.
    // À appeler dans une transaction, sur un produit verrouillé (lockForUpdate).
    public function mouvementer(string $type, int $variation, array $infos = []): MouvementStock
    {
        $this->stock += $variation;
        $this->save();

        return $this->mouvements()->create($infos + [
            'user_id'     => auth()->id(),
            'type'        => $type,
            'quantite'    => $variation,
            'stock_apres' => $this->stock,
        ]);
    }

    // Gain sur une unité, null si le prix d'achat est inconnu
    public function marge(): ?int
    {
        return $this->prix_achat === null ? null : $this->prix_vente - $this->prix_achat;
    }

    public function stockBas(): bool
    {
        return $this->stock <= $this->seuil_alerte;
    }

    public function etatStock(): string
    {
        return $this->stock <= 0 ? 'epuise' : ($this->stockBas() ? 'bas' : 'ok');
    }

    public function lignes()
    {
        return $this->hasMany(LigneVente::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}