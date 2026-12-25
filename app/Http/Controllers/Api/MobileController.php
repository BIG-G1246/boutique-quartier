<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\LigneVente;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class MobileController extends Controller
{
    // Le téléphone échange l'e-mail et le mot de passe contre un jeton, qu'il joint ensuite à chaque demande
    public function connecter(Request $request)
    {
        $donnees = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower($donnees['email']))->first();
        if (! $user?->actif || ! Hash::check($donnees['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('Identifiants incorrects.')]);
        }

        return [
            'jeton'       => $user->createToken('mobile', expiresAt: now()->addDays(90))->plainTextToken,
            'utilisateur' => ['id' => $user->id, 'nom' => $user->name, 'gerant' => $user->role === 'gerant'],
        ];
    }

    public function deconnecter(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    // Tout ce qu'il faut pour vendre, en un seul envoi : le téléphone le garde pour le hors ligne
    public function boutique(Request $request)
    {
        $gerant = $request->user()->can('gerer');

        return [
            'nom'        => config('app.name'),
            'adresse'    => config('boutique.adresse'),
            'telephone'  => config('boutique.telephone'),
            'message'    => config('boutique.message'),
            'produits'   => Produit::where('actif', true)->orderBy('nom')->get()->map(fn ($p) => [
                'id'        => $p->id,
                'nom'       => $p->nom,
                'categorie' => Produit::CATEGORIES[$p->categorie] ?? $p->categorie,
                'prix'      => $p->prix_vente,
                'stock'     => $p->stock,
                'stock_bas' => $p->stockBas(),
                'photo'     => $p->photo ? 'photos/produits/' . $p->photo : null,
            ]),
            'clients'    => Client::query()
                ->withSum('credits as total_credits', 'total')
                ->withSum('paiements as total_payes', 'montant')
                ->orderBy('nom')->get()
                ->map(fn ($c) => ['id' => $c->id, 'nom' => $c->nom, 'telephone' => $c->telephone, 'dette' => $c->dette()]),
            'chiffres'   => $gerant ? $this->chiffres() : null,   // jamais envoyé au vendeur
        ];
    }

    public function ventes()
    {
        return Vente::with(['lignes.produit', 'client', 'user'])->latest('date_vente')->limit(30)->get()->map(fn ($v) => [
            'id'      => $v->id,
            'date'    => $v->date_vente->toIso8601String(),
            'total'   => $v->total,
            'mode'    => $v->mode_paiement,
            'annulee' => $v->annulee_le !== null,
            'credit'  => $v->type_paiement === 'credit',
            'client'  => $v->client?->nom,
            'vendeur' => $v->user->name,
            'lignes'  => $v->lignes->map(fn ($l) => ['nom' => $l->produit->nom, 'quantite' => $l->quantite, 'prix' => $l->prix_unitaire]),
        ]);
    }

    private function chiffres(): array
    {
        $mois = now()->startOfMonth();

        return [
            'jour'     => (int) Vente::valides()->whereDate('date_vente', today())->sum('total'),
            'nb_jour'  => Vente::valides()->whereDate('date_vente', today())->count(),
            'mois'     => (int) Vente::valides()->where('date_vente', '>=', $mois)->sum('total'),
            'benefice' => (int) LigneVente::join('ventes', 'ventes.id', '=', 'ligne_ventes.vente_id')
                ->whereNull('ventes.annulee_le')
                ->where('ventes.date_vente', '>=', $mois)
                ->selectRaw(LigneVente::SQL_BENEFICE . ' as benefice')->value('benefice'),
        ];
    }
}
