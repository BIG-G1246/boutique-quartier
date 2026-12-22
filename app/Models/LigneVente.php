<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneVente extends Model
{
    protected $fillable = ['vente_id', 'produit_id', 'quantite', 'prix_unitaire', 'prix_achat'];

    // Bénéfice et chiffre d'affaires des lignes dont le prix d'achat est connu
    public const SQL_BENEFICE = 'COALESCE(SUM(CASE WHEN ligne_ventes.prix_achat IS NOT NULL THEN (CAST(ligne_ventes.prix_unitaire AS SIGNED) - CAST(ligne_ventes.prix_achat AS SIGNED)) * CAST(ligne_ventes.quantite AS SIGNED) END), 0)';

    public const SQL_VENTES_SANS_COUT = 'COALESCE(SUM(CASE WHEN ligne_ventes.prix_achat IS NULL THEN ligne_ventes.prix_unitaire * ligne_ventes.quantite END), 0)';

    public function benefice(): ?int
    {
        return $this->prix_achat === null ? null : ($this->prix_unitaire - $this->prix_achat) * $this->quantite;
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}