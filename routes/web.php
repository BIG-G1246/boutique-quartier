<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemarrageController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\ReferencementController;
use App\Http\Controllers\ReglageController;
use App\Http\Controllers\StockController;
use App\Http\Middleware\CompteActif;

// Page d'accueil publique
Route::view('/', 'accueil')->name('accueil');

Route::view('/confidentialite', 'legal.confidentialite')->name('confidentialite');
Route::view('/conditions', 'legal.conditions')->name('conditions');
Route::get('/robots.txt', [ReferencementController::class, 'robots']);
Route::get('/sitemap.xml', [ReferencementController::class, 'sitemap'])->name('sitemap');

// Changement de langue (français / lingala)
Route::get('/langue/{locale}', function (string $locale) {
    session(['locale' => $locale]);
    return back();
})->whereIn('locale', ['fr', 'ln'])->name('langue');

// Premier démarrage après le Setup Windows : créer le compte du gérant ou reprendre une boutique
Route::get('/demarrage', [DemarrageController::class, 'formulaire'])->name('demarrage');
Route::post('/demarrage', [DemarrageController::class, 'enregistrer'])->middleware('throttle:20,1');

// Connexion
Route::get('/connexion', [AuthController::class, 'formulaire'])->name('login')->middleware('guest');
Route::post('/connexion', [AuthController::class, 'connecter'])->middleware(['guest', 'throttle:connexion']);
Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'auth.session', CompteActif::class])->group(function () {
    Route::get('/mon-compte', [CompteController::class, 'edit'])->name('compte');
    Route::put('/mon-compte', [CompteController::class, 'update'])->name('compte.update');

    Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');

    // Réservé au gérant
    Route::middleware('can:gerer')->group(function () {
        Route::get('/tableau-de-bord', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/produits/archives', [ProduitController::class, 'archives'])->name('produits.archives');
        Route::get('/produits/creer', [ProduitController::class, 'create'])->name('produits.create');
        Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
        Route::get('/produits/{produit}/modifier', [ProduitController::class, 'edit'])->name('produits.edit');
        Route::put('/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
        Route::delete('/produits/{produit}', [ProduitController::class, 'archiver'])->name('produits.archiver');
        Route::post('/produits/{produit}/restaurer', [ProduitController::class, 'restaurer'])->name('produits.restaurer');
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/produits/{produit}/stock', [StockController::class, 'show'])->name('stock.show');
        Route::post('/produits/{produit}/stock', [StockController::class, 'store'])->name('stock.store');

        Route::resource('fournisseurs', FournisseurController::class)->parameters(['fournisseurs' => 'fournisseur']);
        Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
        Route::get('/rapports/export', [RapportController::class, 'exporter'])->name('rapports.export');
        Route::post('/ventes/{vente}/annuler', [VenteController::class, 'annuler'])->name('ventes.annuler');

        Route::get('/caisse', [CaisseController::class, 'index'])->name('caisse.index');
        Route::post('/caisse', [CaisseController::class, 'cloturer'])->name('caisse.cloturer');
        Route::post('/depenses', [CaisseController::class, 'depenser'])->name('depenses.store');
        Route::delete('/depenses/{depense}', [CaisseController::class, 'supprimerDepense'])->name('depenses.destroy');

        Route::resource('equipe', EquipeController::class)->parameters(['equipe' => 'membre'])->except(['show', 'destroy']);
        Route::get('/ma-boutique', [ReglageController::class, 'edit'])->name('reglages');
        Route::put('/ma-boutique', [ReglageController::class, 'update'])->name('reglages.update');
        Route::post('/ma-boutique/photos', [ReglageController::class, 'photos'])->name('reglages.photos');

        Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    });

    // Clients
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/creer', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{client}/modifier', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::post('/clients/{client}/paiements', [PaiementController::class, 'store'])->name('paiements.store');

    // Ventes
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/creer', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    Route::view('/ventes/en-attente', 'ventes.attente')->name('ventes.attente');
    Route::get('/ventes/{vente}/ticket', [VenteController::class, 'ticket'])->name('ventes.ticket');
    // Sert à savoir si le serveur répond, et à obtenir un jeton de sécurité frais
    Route::get('/jeton', fn () => response()->json(['jeton' => csrf_token(), 'utilisateur' => auth()->id()])->header('Cache-Control', 'no-store'))->name('jeton');
    Route::get('/ventes/{vente}', [VenteController::class, 'show'])->name('ventes.show');
});