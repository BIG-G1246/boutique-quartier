<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Le mot de passe est haché automatiquement par le modèle User
        User::create(['name' => 'Gérant', 'email' => 'gerant@boutique.cg', 'password' => env('GERANT_PASSWORD'), 'role' => 'gerant']);
        User::create(['name' => 'Vendeur', 'email' => 'vendeur@boutique.cg', 'password' => env('VENDEUR_PASSWORD'), 'role' => 'vendeur']);

        // Prix et stocks fictifs, à adapter à ta boutique de référence
        $produits = [
            ['Eau minérale 1,5 L', 'boissons', 500, 40, 10],
            ['Jus de fruits 1 L', 'boissons', 1000, 25, 8],
            ['Boisson gazeuse 50 cl', 'boissons', 500, 60, 12],
            ['Riz 1 kg', 'alimentaire', 1000, 50, 10],
            ['Sucre 1 kg', 'alimentaire', 1200, 30, 8],
            ['Huile 1 L', 'alimentaire', 1800, 20, 6],
            ['Farine 1 kg', 'alimentaire', 900, 3, 8],
            ['Pâtes 500 g', 'alimentaire', 700, 35, 8],
            ['Savon de ménage', 'hygiene', 300, 45, 10],
            ['Lessive 500 g', 'hygiene', 1500, 18, 5],
            ['Dentifrice', 'hygiene', 1200, 4, 6],
            ['Papier toilette', 'hygiene', 400, 30, 8],
            ['Piles AA (paire)', 'petits_articles', 500, 22, 6],
            ['Allumettes', 'petits_articles', 100, 80, 20],
            ['Bougies (lot de 4)', 'petits_articles', 600, 2, 5],
            ['Cahier 100 pages', 'petits_articles', 500, 28, 8],
        ];

        foreach ($produits as [$nom, $categorie, $prix, $stock, $seuil]) {
            Produit::create([
                'nom' => $nom, 'categorie' => $categorie,
                'prix_vente' => $prix, 'stock' => $stock, 'seuil_alerte' => $seuil,
            ]);
        }

        foreach ([['Mama Odette', '060000001'], ['Papa Jean', '060000002'], ['Tante Rose', '060000003'], ['Grand Frère Eddy', null]] as [$nom, $tel]) {
            Client::create(['nom' => $nom, 'telephone' => $tel]);
        }
    }
}