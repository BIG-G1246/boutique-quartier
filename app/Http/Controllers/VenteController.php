<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        // Filtres lus dans l'URL, vérifiés avant usage
        $date     = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : null;
        $du       = $date($request->query('du'));
        $au       = $date($request->query('au'));
        $type     = in_array($request->query('type'), ['comptant', 'credit'], true) ? $request->query('type') : null;
        $clientId = $request->integer('client') ?: null;

        $requete = Vente::query()
            ->when($du, fn ($q) => $q->whereDate('date_vente', '>=', $du))
            ->when($au, fn ($q) => $q->whereDate('date_vente', '<=', $au))
            ->when($type, fn ($q) => $q->where('type_paiement', $type))
            ->when($clientId, fn ($q) => $q->where('client_id', $clientId));

        $totaux = (clone $requete)->selectRaw(
            "COUNT(*) as nb, COALESCE(SUM(total), 0) as somme,
            COALESCE(SUM(CASE WHEN type_paiement = 'credit' THEN total END), 0) as credit"
        )->first();

        return view('ventes.index', [
            'ventes'   => $requete->with(['client', 'user'])->latest('date_vente')->paginate(15)->withQueryString(),
            'totaux'   => $totaux,
            'clients'  => Client::orderBy('nom')->get(),
            'du'       => $du,
            'au'       => $au,
            'type'     => $type,
            'clientId' => $clientId,
        ]);
    }

    public function create(Request $request)
    {
        return view('ventes.create', [
            'produits'     => Produit::where('actif', true)->orderBy('nom')->get(),
            'clients'      => Client::orderBy('nom')->get(),
            'clientChoisi' => $request->integer('client') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'type_paiement'       => ['required', Rule::in(['comptant', 'credit'])],
            'client_id'           => ['nullable', 'exists:clients,id', Rule::requiredIf($request->input('type_paiement') === 'credit')],
            'lignes'              => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', 'integer', 'exists:produits,id'],
            'lignes.*.quantite'   => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $vente = DB::transaction(function () use ($donnees) {
            // Un même produit sur deux lignes : on additionne les quantités
            $quantites = collect($donnees['lignes'])
                ->groupBy('produit_id')
                ->map(fn ($lignes) => $lignes->sum('quantite'));

            // Verrou : deux ventes simultanées ne peuvent pas vendre le même dernier article
            $produits = Produit::whereIn('id', $quantites->keys())
                ->where('actif', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            foreach ($quantites as $id => $quantite) {
                $produit = $produits->get($id);

                if (! $produit) {
                    throw ValidationException::withMessages(['lignes' => __("Un produit sélectionné n'est plus disponible.")]);
                }
                if ($produit->stock < $quantite) {
                    throw ValidationException::withMessages([
                        'lignes' => __('Stock insuffisant pour « :produit » : :stock disponible(s), :demande demandé(s).', [
                            'produit' => $produit->nom, 'stock' => $produit->stock, 'demande' => $quantite,
                        ]),
                    ]);
                }
                $total += $produit->prix_vente * $quantite;
            }

            $vente = Vente::create([
                'user_id'       => auth()->id(),
                'client_id'     => $donnees['client_id'] ?? null,
                'date_vente'    => now(),
                'total'         => $total,
                'type_paiement' => $donnees['type_paiement'],
            ]);

            foreach ($quantites as $id => $quantite) {
                $produit = $produits->get($id);
                $vente->lignes()->create([
                    'produit_id'    => $id,
                    'quantite'      => $quantite,
                    'prix_unitaire' => $produit->prix_vente,   // prix figé au moment de la vente
                    'prix_achat'    => $produit->prix_achat,
                ]);
                $produit->mouvementer('vente', -$quantite, ['vente_id' => $vente->id]);
            }

            return $vente;
        });

        return redirect()->route('ventes.show', $vente)->with('succes', __('Vente enregistrée.'));
    }

    public function show(Vente $vente)
    {
        return view('ventes.show', ['vente' => $vente->load(['lignes.produit', 'client', 'user'])]);
    }
}