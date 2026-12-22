<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    // Journal de tous les mouvements de la boutique
    public function index(Request $request)
    {
        $type = $request->query('type');
        $type = is_string($type) && isset(MouvementStock::TYPES[$type]) ? $type : null;

        return view('stock.index', [
            'mouvements' => MouvementStock::with(['produit', 'user', 'fournisseur'])
                ->when($type, fn ($q) => $q->where('type', $type))
                ->latest('id')->paginate(20)->withQueryString(),
            'types'      => MouvementStock::TYPES,
            'type'       => $type,
        ]);
    }

    // Stock d'un produit : formulaire + historique
    public function show(Produit $produit)
    {
        return view('stock.show', [
            'produit'      => $produit,
            'mouvements'   => $produit->mouvements()->with(['user', 'fournisseur'])->latest('id')->paginate(15),
            'types'        => MouvementStock::TYPES,
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request, Produit $produit)
    {
        $donnees = $request->validate([
            'type'           => ['required', Rule::in(['entree', 'perte', 'inventaire'])],
            // Inventaire : quantité comptée, qui peut être 0. Sinon : quantité ajoutée ou perdue.
            'quantite'       => ['required', 'integer', $request->input('type') === 'inventaire' ? 'min:0' : 'min:1', 'max:1000000'],
            'prix_achat'     => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'fournisseur_id' => ['nullable', 'exists:fournisseurs,id'],
            'note'           => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($produit, $donnees) {
            // Verrou : une vente faite au même moment ne peut pas fausser le calcul
            $produit = Produit::whereKey($produit->id)->lockForUpdate()->firstOrFail();
            $type    = $donnees['type'];
            $infos   = ['note' => $donnees['note'] ?? null];

            $variation = match ($type) {
                'entree'     => (int) $donnees['quantite'],
                'perte'      => -(int) $donnees['quantite'],
                'inventaire' => (int) $donnees['quantite'] - $produit->stock,
            };

            if ($produit->stock + $variation < 0) {
                throw ValidationException::withMessages([
                    'quantite' => __('Il ne reste que :stock en stock.', ['stock' => $produit->stock]),
                ]);
            }

            if ($type === 'entree') {
                $infos['fournisseur_id'] = $donnees['fournisseur_id'] ?? null;
                if (isset($donnees['prix_achat'])) {
                    $infos['prix_achat'] = $donnees['prix_achat'];
                    $produit->update(['prix_achat' => $donnees['prix_achat']]);   // dernier prix payé
                }
            }

            $produit->mouvementer($type, $variation, $infos);
        });

        return redirect()->route('stock.show', $produit)->with('succes', __('Mouvement de stock enregistré.'));
    }
}
