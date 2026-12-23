<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Depense;
use App\Models\LigneVente;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $debutMois = now()->startOfMonth();

        $dettes = (int) (Vente::valides()->where('type_paiement', 'credit')->sum('total') - Paiement::sum('montant'));

        $alertes = Produit::where('actif', true)
            ->whereColumn('stock', '<=', 'seuil_alerte')
            ->orderBy('stock')
            ->get();

        $ventesDuMois = fn () => LigneVente::join('ventes', 'ventes.id', '=', 'ligne_ventes.vente_id')
            ->join('produits', 'produits.id', '=', 'ligne_ventes.produit_id')
            ->whereNull('ventes.annulee_le')
            ->where('ventes.date_vente', '>=', $debutMois);

        $plusVendus = $ventesDuMois()
            ->groupBy('produits.id', 'produits.nom')
            ->orderByDesc('quantite_vendue')
            ->limit(5)
            ->get(['produits.nom', DB::raw('SUM(ligne_ventes.quantite) as quantite_vendue')]);

        $benefice = $ventesDuMois()
            ->selectRaw(LigneVente::SQL_BENEFICE . ' as benefice, ' . LigneVente::SQL_VENTES_SANS_COUT . ' as sans_cout')
            ->first();

        $parCategorie = $ventesDuMois()
            ->groupBy('produits.categorie')
            ->orderByDesc('montant')
            ->get(['produits.categorie', DB::raw('SUM(ligne_ventes.prix_unitaire * ligne_ventes.quantite) as montant')]);

        // Ventes des 7 derniers jours (les jours sans vente comptent pour 0)
        $parJour = Vente::valides()->where('date_vente', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(date_vente) as jour, SUM(total) as total')
            ->groupBy('jour')
            ->pluck('total', 'jour');

        $semaine = collect(range(6, 0))->map(function ($i) use ($parJour) {
            $jour = now()->subDays($i);
            return ['label' => $jour->format('d/m'), 'total' => (int) ($parJour[$jour->toDateString()] ?? 0)];
        });

        $endettes = Client::query()
            ->withSum('credits as total_credits', 'total')
            ->withSum('paiements as total_payes', 'montant')
            ->get()
            ->filter(fn ($c) => $c->dette() > 0)
            ->sortByDesc(fn ($c) => $c->dette())
            ->take(5);

        return view('dashboard', [
            'ventesJour'   => Vente::valides()->whereDate('date_vente', today())->sum('total'),
            'nbVentesJour' => Vente::valides()->whereDate('date_vente', today())->count(),
            'ventesMois'   => Vente::valides()->where('date_vente', '>=', $debutMois)->sum('total'),
            'benefice'     => (int) $benefice->benefice,
            'charges'      => (int) Depense::whereDate('jour', '>=', $debutMois)->whereNotIn('categorie', Depense::HORS_RESULTAT)->sum('montant'),
            'sansCout'     => (int) $benefice->sans_cout,
            'dettes'       => $dettes,
            'alertes'      => $alertes,
            'plusVendus'   => $plusVendus,
            'parCategorie' => $parCategorie,
            'semaine'      => $semaine,
            'maxSemaine'   => max(1, $semaine->max('total')),
            'endettes'     => $endettes,
            'categories'   => Produit::CATEGORIES,
        ]);
    }
}