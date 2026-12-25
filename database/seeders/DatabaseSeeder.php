<?php

namespace Database\Seeders;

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

        $this->call(ExempleSeeder::class);
    }
}