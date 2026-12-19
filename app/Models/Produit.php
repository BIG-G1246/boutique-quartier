<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['nom', 'categorie', 'prix_vente', 'stock', 'seuil_alerte', 'photo', 'actif', 'fournisseur_id'];

    protected $casts = ['actif' => 'boolean'];

    public const CATEGORIES = [
    'boissons'        => 'Boissons',
    'alimentaire'     => 'Produits alimentaires',
    'hygiene'         => 'Hygiène et entretien',
    'petits_articles' => 'Épicerie et petits articles',
    'autres'          => 'Autres',
    ];

    public function stockBas(): bool
    {
        return $this->stock <= $this->seuil_alerte;
    }

    public function lignes()
    {
        return $this->hasMany(LigneVente::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}