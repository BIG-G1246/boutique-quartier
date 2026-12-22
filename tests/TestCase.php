<?php

namespace Tests;

use App\Models\Client;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;   // chaque test part d'une base vide, jamais de la vraie base

    protected function gerant(): User
    {
        return User::factory()->create(['role' => 'gerant']);
    }

    protected function vendeur(): User
    {
        return User::factory()->create(['role' => 'vendeur']);
    }

    protected function produit(array $valeurs = []): Produit
    {
        return Produit::create($valeurs + [
            'nom' => 'Riz 1 kg', 'categorie' => 'alimentaire', 'prix_achat' => 750,
            'prix_vente' => 1000, 'stock' => 10, 'seuil_alerte' => 3,
        ])->refresh();
    }

    protected function vendre(Produit $produit, int $quantite, ?Client $client = null)
    {
        return $this->post('/ventes', [
            'type_paiement' => $client ? 'credit' : 'comptant',
            'client_id'     => $client?->id,
            'lignes'        => [['produit_id' => $produit->id, 'quantite' => $quantite]],
        ]);
    }
}
