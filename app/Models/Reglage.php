<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reglage extends Model
{
    // Réglage enregistré par le gérant => configuration Laravel qu'il remplace
    public const CONFIG = [
        'nom'       => 'app.name',
        'adresse'   => 'boutique.adresse',
        'telephone' => 'boutique.telephone',
        'horaires'  => 'boutique.horaires',
        'message'   => 'boutique.message',
    ];

    protected $primaryKey = 'cle';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['cle', 'valeur'];

    public static function appliquer(): void
    {
        foreach (self::pluck('valeur', 'cle') as $cle => $valeur) {
            if (isset(self::CONFIG[$cle])) {
                config([self::CONFIG[$cle] => $valeur]);
            }
        }
    }
}
