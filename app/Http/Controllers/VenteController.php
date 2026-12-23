<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
        $type     = in_array($request->query('type'), ['comptant', 'credit', 'annulee'], true) ? $request->query('type') : null;
        $clientId = $request->integer('client') ?: null;

        $requete = Vente::query()
            ->when($du, fn ($q) => $q->whereDate('date_vente', '>=', $du))
            ->when($au, fn ($q) => $q->whereDate('date_vente', '<=', $au))
            ->when($type === 'annulee', fn ($q) => $q->whereNotNull('annulee_le'))
            ->when($type && $type !== 'annulee', fn ($q) => $q->valides()->where('type_paiement', $type))
            ->when($clientId, fn ($q) => $q->where('client_id', $clientId));

        $totaux = (clone $requete)->valides()->selectRaw(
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
            'categories'   => Produit::CATEGORIES,
            'modes'        => Paiement::MODES,
            'clientChoisi' => $request->integer('client') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'type_paiement'       => ['required', Rule::in(['comptant', 'credit'])],
            'mode_paiement'       => ['nullable', Rule::in(array_keys(Paiement::MODES))],
            'client_id'           => ['nullable', 'exists:clients,id', Rule::requiredIf($request->input('type_paiement') === 'credit')],
            'lignes'              => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', 'integer', 'exists:produits,id'],
            'lignes.*.quantite'   => ['required', 'integer', 'min:1', 'max:100000'],
            'reference'           => ['nullable', 'uuid'],
            'faite_le'            => ['nullable', 'date', 'after:-30 days'],   // vente faite hors ligne, envoyée plus tard
        ]);

        // Vente déjà reçue : on renvoie la même, sans la compter deux fois
        if ($deja = $this->dejaRecue($donnees)) {
            return $this->reponse($request, $deja);
        }

        try {
            $vente = $this->enregistrer($donnees);
        } catch (UniqueConstraintViolationException $e) {
            // Les deux envois sont arrivés exactement en même temps
            $vente = $this->dejaRecue($donnees) ?? throw $e;
        }

        return $this->reponse($request, $vente);
    }

    private function dejaRecue(array $donnees): ?Vente
    {
        return empty($donnees['reference']) ? null
            : Vente::where('reference', $donnees['reference'])->where('user_id', auth()->id())->first();
    }

    private function reponse(Request $request, Vente $vente)
    {
        return $request->expectsJson()
            ? response()->json(['id' => $vente->id])
            : redirect()->route('ventes.show', $vente)->with('ticket', true);
    }

    private function enregistrer(array $donnees): Vente
    {
        $faiteLe = isset($donnees['faite_le']) ? Carbon::parse($donnees['faite_le'])->setTimezone(config('app.timezone')) : now();

        return DB::transaction(function () use ($donnees, $faiteLe) {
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
                'reference'     => $donnees['reference'] ?? null,
                'user_id'       => auth()->id(),
                'client_id'     => $donnees['client_id'] ?? null,
                'date_vente'    => $faiteLe->min(now()),
                'total'         => $total,
                'type_paiement' => $donnees['type_paiement'],
                'mode_paiement' => $donnees['type_paiement'] === 'credit' ? null : ($donnees['mode_paiement'] ?? 'especes'),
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
    }

    // Ticket de caisse, page seule prête à imprimer
    public function ticket(Vente $vente)
    {
        return view('ventes.ticket', ['vente' => $vente->load(['lignes.produit', 'client', 'user']), 'modes' => Paiement::MODES]);
    }

    public function show(Vente $vente)
    {
        return view('ventes.show', ['vente' => $vente->load(['lignes.produit', 'client', 'user', 'annulateur']), 'modes' => Paiement::MODES]);
    }

    // Corrige une erreur : les produits reviennent en stock et la vente ne compte plus, mais elle reste visible
    public function annuler(Request $request, Vente $vente)
    {
        $donnees = $request->validate(['motif' => ['required', 'string', 'max:255']]);

        DB::transaction(function () use ($vente, $donnees) {
            $vente = Vente::whereKey($vente->id)->lockForUpdate()->firstOrFail();
            if ($vente->annulee_le) {
                throw ValidationException::withMessages(['motif' => __('Cette vente est déjà annulée.')]);
            }

            if ($vente->type_paiement === 'credit') {
                $client = Client::whereKey($vente->client_id)->lockForUpdate()->first();
                if ($client && $client->dette() < $vente->total) {
                    throw ValidationException::withMessages(['motif' => __('Ce client a déjà payé une partie de cette vente : elle ne peut plus être annulée.')]);
                }
            }

            foreach ($vente->lignes()->orderBy('produit_id')->get() as $ligne) {
                Produit::whereKey($ligne->produit_id)->lockForUpdate()->firstOrFail()
                    ->mouvementer('annulation', $ligne->quantite, ['vente_id' => $vente->id, 'note' => $donnees['motif']]);
            }

            $vente->update(['annulee_le' => now(), 'annulee_par' => auth()->id(), 'motif_annulation' => $donnees['motif']]);
        });

        return redirect()->route('ventes.show', $vente)->with('succes', __('Vente annulée. Les produits sont revenus en stock.'));
    }
}