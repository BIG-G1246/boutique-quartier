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
        if (strlen((string) config('boutique.gerant_password')) < 8 || strlen((string) config('boutique.vendeur_password')) < 8) {
            throw new \RuntimeException('Renseignez GERANT_PASSWORD et VENDEUR_PASSWORD (8 caractères minimum) dans le fichier .env.');
        }

        // Le mot de passe est haché automatiquement par le modèle User
        User::create(['name' => 'Gérant', 'email' => 'gerant@boutique.cg', 'password' => config('boutique.gerant_password'), 'role' => 'gerant']);
        User::create(['name' => 'Vendeur', 'email' => 'vendeur@boutique.cg', 'password' => config('boutique.vendeur_password'), 'role' => 'vendeur']);

        // Prix (achat puis vente) et stocks fictifs, à adapter à ta boutique de référence
        $produits = [
            ['Eau minérale 1,5 L', 'boissons', 350, 500, 40, 10],
            ['Jus de fruits 1 L', 'boissons', 750, 1000, 25, 8],
            ['Boisson gazeuse 50 cl', 'boissons', 350, 500, 60, 12],
            ['Riz 1 kg', 'alimentaire', 750, 1000, 50, 10],
            ['Sucre 1 kg', 'alimentaire', 950, 1200, 30, 8],
            ['Huile 1 L', 'alimentaire', 1450, 1800, 20, 6],
            ['Farine 1 kg', 'alimentaire', 680, 900, 3, 8],
            ['Pâtes 500 g', 'alimentaire', 520, 700, 35, 8],
            ['Pain', 'alimentaire', 60, 75, 80, 10],
            ['Sardines 125 g', 'alimentaire', 280, 400, 20, 5],
            ['Lait en poudre 400 g', 'alimentaire', 1900, 2300, 15, 4],
            ['Biscuits', 'alimentaire', 60, 100, 40, 10],
            ['Bonbons', 'alimentaire', 15, 25, 200, 40],
            ['Savon de ménage', 'hygiene', 200, 300, 45, 10],
            ['Lessive 500 g', 'hygiene', 1150, 1500, 18, 5],
            ['Dentifrice', 'hygiene', 950, 1200, 4, 6],
            ['Papier toilette', 'hygiene', 280, 400, 30, 8],
            ['Piles AA (paire)', 'petits_articles', 350, 500, 22, 6],
            ['Allumettes', 'petits_articles', 60, 100, 80, 20],
            ['Bougies (lot de 4)', 'petits_articles', 420, 600, 2, 5],
            ['Cahier 100 pages', 'petits_articles', 350, 500, 28, 8],
            ['Ampoule LED', 'autres', 900, 1300, 12, 4],
            ['Cadenas', 'autres', 1100, 1600, 8, 3],
        ];

        foreach ($produits as [$nom, $categorie, $achat, $prix, $stock, $seuil]) {
            Produit::create([
                'nom' => $nom, 'categorie' => $categorie,
                'prix_achat' => $achat, 'prix_vente' => $prix, 'stock' => $stock, 'seuil_alerte' => $seuil,
            ]);
        }

        foreach ([['Mama Odette', '060000001'], ['Papa Jean', '060000002'], ['Tante Rose', '060000003'], ['Grand Frère Eddy', null]] as [$nom, $tel]) {
            Client::create(['nom' => $nom, 'telephone' => $tel]);
        }
    }
}