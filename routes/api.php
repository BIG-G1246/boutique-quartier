<?php

// Adresses utilisées par l'application mobile Flutter (dossier mobile/).
// Elles répondent en JSON et passent par les mêmes contrôleurs que le site.

use App\Http\Controllers\AlerteController;
use App\Http\Controllers\Api\MobileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

Route::post('/connexion', [MobileController::class, 'connecter'])->middleware('throttle:connexion')->name('api.connexion');

// Cloche des pages du site, et notifications Windows de Boutique.exe
Route::get('/alertes/{user}', [AlerteController::class, 'page'])->middleware('signed:relative')->name('api.alertes.page');
Route::get('/pc/alertes', [AlerteController::class, 'pc'])->name('api.pc.alertes');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/deconnexion', [MobileController::class, 'deconnecter'])->name('deconnexion');
    Route::get('/boutique', [MobileController::class, 'boutique'])->name('boutique');
    Route::get('/alertes', [AlerteController::class, 'mobile'])->name('alertes');
    Route::get('/ventes', [MobileController::class, 'ventes'])->name('ventes.index');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::post('/clients/{client}/paiements', [PaiementController::class, 'store'])->name('paiements.store');
});
