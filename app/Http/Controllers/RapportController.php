<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use App\Models\LigneVente;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        [$du, $au] = $this->periode($request);

        $resume = Vente::valides()->whereDate('date_vente', '>=', $du)->whereDate('date_vente', '<=', $au)
            ->selectRaw("COUNT(*) as nb, COALESCE(SUM(total), 0) as total,
                COALESCE(SUM(CASE WHEN type_paiement = 'comptant' THEN total END), 0) as comptant,
                COALESCE(SUM(CASE WHEN type_paiement = 'credit' THEN total END), 0) as credit")
            ->first();

        $encaisse = Paiement::whereDate('date_paiement', '>=', $du)->whereDate('date_paiement', '<=', $au)
            ->selectRaw('mode_paiement, SUM(montant) as total')
            ->groupBy('mode_paiement')
            ->pluck('total', 'mode_paiement');

        $lignes = fn () => LigneVente::join('ventes', 'ventes.id', '=', 'ligne_ventes.vente_id')
            ->join('produits', 'produits.id', '=', 'ligne_ventes.produit_id')
            ->whereNull('ventes.annulee_le')
            ->whereDate('ventes.date_vente', '>=', $du)
            ->whereDate('ventes.date_vente', '<=', $au);

        $plusVendus = $lignes()
            ->groupBy('produits.id', 'produits.nom')
            ->orderByDesc('qte_vendue')
            ->limit(10)
            ->get(['produits.nom', DB::raw('SUM(ligne_ventes.quantite) as qte_vendue'), DB::raw('SUM(ligne_ventes.prix_unitaire * ligne_ventes.quantite) as montant'),
                DB::raw(LigneVente::SQL_BENEFICE . ' as benefice'), DB::raw(LigneVente::SQL_VENTES_SANS_COUT . ' as sans_cout')]);

        $benefice = $lignes()
            ->selectRaw(LigneVente::SQL_BENEFICE . ' as benefice, ' . LigneVente::SQL_VENTES_SANS_COUT . ' as sans_cout')
            ->first();

        $parCategorie = $lignes()
            ->groupBy('produits.categorie')
            ->orderByDesc('montant')
            ->get(['produits.categorie', DB::raw('SUM(ligne_ventes.prix_unitaire * ligne_ventes.quantite) as montant')]);

        $parVendeur = Vente::valides()->join('users', 'users.id', '=', 'ventes.user_id')
            ->whereDate('ventes.date_vente', '>=', $du)
            ->whereDate('ventes.date_vente', '<=', $au)
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('montant')
            ->get(['users.name', DB::raw('COUNT(*) as nb'), DB::raw('SUM(ventes.total) as montant')]);

        $depenses = Depense::whereDate('jour', '>=', $du)->whereDate('jour', '<=', $au)
            ->selectRaw('categorie, SUM(montant) as total')->groupBy('categorie')->orderByDesc('total')->pluck('total', 'categorie');
        $charges = (int) $depenses->except(Depense::HORS_RESULTAT)->sum();

        return view('rapports.index', [
            'du'              => $du,
            'au'              => $au,
            'resume'          => $resume,
            'benefice'        => (int) $benefice->benefice,
            'depenses'        => $depenses,
            'charges'         => $charges,
            'resultat'        => (int) $benefice->benefice - $charges,
            'libellesDepenses' => Depense::CATEGORIES,
            'annulees'        => Vente::whereNotNull('annulee_le')->whereDate('date_vente', '>=', $du)->whereDate('date_vente', '<=', $au)->count(),
            'sansCout'        => (int) $benefice->sans_cout,
            'encaisse'        => $encaisse,
            'totalEncaisse'   => $resume->comptant + $encaisse->sum(),
            'dettes'          => (int) (Vente::valides()->where('type_paiement', 'credit')->sum('total') - Paiement::sum('montant')),
            'plusVendus'      => $plusVendus,
            'parCategorie'    => $parCategorie,
            'parVendeur'      => $parVendeur,
            'aReapprovisionner' => Produit::with('fournisseur')->where('actif', true)->whereColumn('stock', '<=', 'seuil_alerte')->orderBy('stock')->get(),
            'categories'      => Produit::CATEGORIES,
            'modes'           => Paiement::MODES,
        ]);
    }

    // Les ventes de la période dans un fichier CSV, qui s'ouvre avec Excel
    public function exporter(Request $request)
    {
        [$du, $au] = $this->periode($request);

        // Un texte qui commence par = + - @ serait exécuté comme une formule par Excel
        $texte = fn (?string $t) => preg_match('/^[=+\-@\t\r]/', (string) $t) ? "'" . $t : (string) $t;

        return response()->streamDownload(function () use ($du, $au, $texte) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF");   // indique à Excel que les accents sont en UTF-8
            $ligne = fn (array $cases) => fputcsv($sortie, $cases, ';', '"', '');
            $ligne([__('N°'), __('Date'), __('Produit'), __('Quantité'), __('Prix unitaire'), __('Sous-total'), __('Type'), __('Client'), __('Vendeur'), __('État')]);

            Vente::with(['lignes.produit', 'client', 'user'])
                ->whereDate('date_vente', '>=', $du)->whereDate('date_vente', '<=', $au)
                ->chunkById(200, function ($ventes) use ($ligne, $texte) {
                    foreach ($ventes as $v) {
                        foreach ($v->lignes as $l) {
                            $ligne([$v->id, $v->date_vente->format('d/m/Y H:i'), $texte($l->produit->nom), $l->quantite, $l->prix_unitaire,
                                $l->quantite * $l->prix_unitaire, $v->type_paiement === 'credit' ? __('À crédit') : __('Comptant'),
                                $texte($v->client?->nom), $texte($v->user->name), $v->annulee_le ? __('Annulée') : __('Valide')]);
                        }
                    }
                });
            fclose($sortie);
        }, "ventes_{$du}_{$au}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function periode(Request $request): array
    {
        $date = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : null;
        $du = $date($request->query('du')) ?? now()->startOfMonth()->toDateString();
        $au = $date($request->query('au')) ?? now()->toDateString();

        return $du > $au ? [$au, $du] : [$du, $au];
    }
}
