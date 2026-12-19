<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = ['client_id', 'user_id', 'montant', 'mode_paiement', 'date_paiement'];

    protected $casts = ['date_paiement' => 'datetime'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public const MODES = [
        'especes'      => 'Espèces',
        'mtn_momo'     => 'MTN MoMo',
        'airtel_money' => 'Airtel Money',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}