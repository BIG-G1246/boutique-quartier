<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    public const JOURS = [
        'lun' => 'Lundi', 'mar' => 'Mardi', 'mer' => 'Mercredi', 'jeu' => 'Jeudi',
        'ven' => 'Vendredi', 'sam' => 'Samedi', 'dim' => 'Dimanche',
    ];

    protected $fillable = ['nom', 'contact', 'telephone', 'adresse', 'heure_ouverture', 'heure_fermeture', 'jours', 'notes'];

    protected $casts = ['jours' => 'array'];

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    // true = ouvert, false = fermé, null = horaires non renseignés
    public function ouvertMaintenant(): ?bool
    {
        if (! $this->heure_ouverture || ! $this->heure_fermeture || ! $this->jours) {
            return null;
        }
        $cle = array_keys(self::JOURS)[now()->dayOfWeekIso - 1];
        if (! in_array($cle, $this->jours, true)) {
            return false;
        }
        $heure = now()->format('H:i');

        return $heure >= substr($this->heure_ouverture, 0, 5) && $heure <= substr($this->heure_fermeture, 0, 5);
    }
}