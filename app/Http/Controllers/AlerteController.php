<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\User;
use App\Services\Alertes;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    // Pour une page ouverte dans le navigateur (adresse signée)
    public function page(Request $request, User $user)
    {
        abort_unless($user->actif, 403);
        app()->setLocale($request->query('langue') === 'ln' ? 'ln' : 'fr');

        return response()->json(Alertes::pour($user))->header('Cache-Control', 'no-store');
    }

    // Pour l'application du téléphone (jeton)
    public function mobile(Request $request)
    {
        return Alertes::pour($request->user());
    }

    // Pour Boutique.exe : une ligne par produit, « numéro, état, nom » séparés par des tabulations
    public function pc(Request $request)
    {
        $cle = (string) config('boutique.cle_pc');
        abort_unless($cle !== '' && hash_equals($cle, (string) $request->header('X-Boutique-Pc')), 403);

        $lignes = Produit::where('actif', true)->whereColumn('stock', '<=', 'seuil_alerte')->orderBy('stock')->orderBy('nom')->get()
            ->map(fn ($p) => $p->id . "\t" . $p->etatStock() . "\t" . preg_replace('/\s+/u', ' ', $p->nom));

        return response($lignes->implode("\n"), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
