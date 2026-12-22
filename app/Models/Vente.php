<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = ['reference', 'user_id', 'client_id', 'date_vente', 'total', 'type_paiement'];

    protected $casts = ['date_vente' => 'datetime'];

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