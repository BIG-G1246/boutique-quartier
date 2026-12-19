<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['nom', 'telephone', 'photo'];

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    // Dette = ventes à crédit - paiements reçus.
    // Utilise les sommes préchargées (withSum) quand elles existent.
    public function dette(): int
    {
        $credits = $this->credits ?? $this->ventes()->where('type_paiement', 'credit')->sum('total');
        $payes   = $this->payes ?? $this->paiements()->sum('montant');

        return (int) ($credits - $payes);
    }
}