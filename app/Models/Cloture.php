<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cloture extends Model
{
    protected $fillable = ['user_id', 'jour', 'fond', 'attendu', 'compte', 'note'];

    // Négatif : il manque de l'argent. Positif : il y en a trop.
    public function ecart(): int
    {
        return $this->compte - $this->attendu;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // L'argent entré et sorti pendant une journée, pour chaque mode de paiement.
    // Une vente annulée un autre jour compte le jour de la vente, puis comme un remboursement le jour de l'annulation.
    public static function mouvements(string $jour): array
    {
        $parMode = fn ($requete, string $somme) => $requete->selectRaw("mode_paiement, SUM({$somme}) as montant")
            ->groupBy('mode_paiement')->pluck('montant', 'mode_paiement');

        $ventes         = $parMode(Vente::where('type_paiement', 'comptant')->whereDate('date_vente', $jour), 'total');
        $remboursements = $parMode(Vente::where('type_paiement', 'comptant')->whereDate('annulee_le', $jour), 'total');
        $dettes         = $parMode(Paiement::whereDate('date_paiement', $jour), 'montant');
        $depenses       = $parMode(Depense::whereDate('jour', $jour), 'montant');

        return collect(Paiement::MODES)->map(function ($libelle, $mode) use ($ventes, $remboursements, $dettes, $depenses) {
            $l = [
                'ventes'         => (int) ($ventes[$mode] ?? 0),
                'dettes'         => (int) ($dettes[$mode] ?? 0),
                'remboursements' => (int) ($remboursements[$mode] ?? 0),
                'depenses'       => (int) ($depenses[$mode] ?? 0),
            ];

            return $l + ['solde' => $l['ventes'] + $l['dettes'] - $l['remboursements'] - $l['depenses']];
        })->all();
    }
}
