<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    public const CATEGORIES = [
        'loyer'         => 'Loyer',
        'electricite'   => 'Électricité et eau',
        'transport'     => 'Transport',
        'salaire'       => 'Salaire',
        'taxes'         => 'Taxes',
        'marchandises'  => 'Achat de marchandises',
        'retrait'       => 'Retrait du gérant',
        'autre'         => 'Autre dépense',
    ];

    // L'argent sort de la caisse, mais le résultat ne change pas : la marchandise est déjà
    // comptée dans le bénéfice (prix d'achat), et un retrait n'est pas une charge.
    public const HORS_RESULTAT = ['marchandises', 'retrait'];

    protected $fillable = ['user_id', 'jour', 'categorie', 'libelle', 'montant', 'mode_paiement'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
