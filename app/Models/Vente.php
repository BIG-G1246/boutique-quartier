<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = ['reference', 'user_id', 'client_id', 'date_vente', 'total', 'type_paiement', 'mode_paiement', 'annulee_le', 'annulee_par', 'motif_annulation'];

    protected $casts = ['date_vente' => 'datetime', 'annulee_le' => 'datetime'];

    // Toutes les sommes de l'application passent par ici : une vente annulée ne compte plus
    public function scopeValides(Builder $requete): void
    {
        $requete->whereNull('ventes.annulee_le');
    }

    public function annulateur()
    {
        return $this->belongsTo(User::class, 'annulee_par');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lignes()
    {
        return $this->hasMany(LigneVente::class);
    }
}