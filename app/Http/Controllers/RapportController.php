<?php

namespace App\Http\Controllers;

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
        $date = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : null;
        $du = $date($request->query('du')) ?? now()->startOfMonth()->toDateString();
        $au = $date($request->query('au')) ?? now()->toDateString();
        if ($du > $au) {
            [$du, $au] = [$au, $du];
        }

        $resume = Vente::whereDate('date_vente', '>=', $du)->whereDate('date_vente', '<=', $au)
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

        $parVendeur = Vente::join('users', 'users.id', '=', 'ventes.user_id')
            ->whereDate('ventes.date_vente', '>=', $du)
            ->whereDate('ventes.date_vente', '<=', $au)
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('montant')
            ->get(['users.name', DB::raw('COUNT(*) as nb'), DB::raw('SUM(ventes.total) as montant')]);

        return view('rapports.index', [
            'du'              => $du,
            'au'              => $au,
            'resume'          => $resume,
            'benefice'        => (int) $benefice->benefice,
            'sansCout'        => (int) $benefice->sans_cout,
            'encaisse'        => $encaisse,
            'totalEncaisse'   => $resume->comptant + $encaisse->sum(),
            'dettes'          => (int) (Vente::where('type_paiement', 'credit')->sum('total') - Paiement::sum('montant')),
            'plusVendus'      => $plusVendus,
            'parCategorie'    => $parCategorie,
            'parVendeur'      => $parVendeur,
            'aReapprovisionner' => Produit::with('fournisseur')->where('actif', true)->whereColumn('stock', '<=', 'seuil_alerte')->orderBy('stock')->get(),
            'categories'      => Produit::CATEGORIES,
            'modes'           => Paiement::MODES,
        ]);
    }
}