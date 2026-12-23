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

    // Ce que le client a pris à crédit, sans les ventes annulées
    public function credits()
    {
        return $this->ventes()->valides()->where('type_paiement', 'credit');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    // Dette = ventes à crédit - paiements reçus.
    // Utilise les sommes préchargées (withSum) quand elles existent.
    public function dette(): int
    {
        $credits = $this->total_credits ?? $this->credits()->sum('total');
        $payes   = $this->total_payes ?? $this->paiements()->sum('montant');

        return (int) ($credits - $payes);
    }

    // Lien WhatsApp avec un rappel déjà écrit. Rien n'est envoyé sans l'accord de l'utilisateur.
    public function rappelWhatsApp(): ?string
    {
        $numero = preg_replace('/\D/', '', (string) $this->telephone);
        if (str_starts_with($numero, '00')) {
            $numero = substr($numero, 2);
        } elseif (strlen($numero) === 9 && ! str_starts_with((string) $this->telephone, '+')) {
            $numero = '242' . $numero;   // numéro du Congo écrit sans l'indicatif
        }
        if (strlen($numero) < 10 || $this->dette() <= 0) {
            return null;
        }

        return 'https://wa.me/' . $numero . '?text=' . rawurlencode(__('Bonjour :nom, petit rappel de :boutique : il vous reste :montant FCFA à payer. Merci !', [
            'nom' => $this->nom, 'boutique' => config('app.name'), 'montant' => number_format($this->dette(), 0, ',', ' '),
        ]));
    }
}