<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    public const TYPES = [
        'initial'    => 'Stock de départ',
        'entree'     => 'Réapprovisionnement',
        'vente'      => 'Vente',
        'annulation' => 'Vente annulée',
        'perte'      => 'Perte',
        'inventaire' => 'Inventaire',
    ];

    protected $table = 'mouvements_stock';

    protected $fillable = ['produit_id', 'user_id', 'fournisseur_id', 'vente_id', 'type', 'quantite', 'stock_apres', 'prix_achat', 'note'];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}
