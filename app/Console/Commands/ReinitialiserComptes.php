<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ReinitialiserComptes extends Command
{
    protected $signature = 'comptes:motdepasse';

    protected $description = 'Donne au gérant et au vendeur les mots de passe écrits dans .env';

    public function handle(): int
    {
        $comptes = [
            'gerant'  => ['Gérant', 'gerant@boutique.cg', config('boutique.gerant_password'), 'GERANT_PASSWORD'],
            'vendeur' => ['Vendeur', 'vendeur@boutique.cg', config('boutique.vendeur_password'), 'VENDEUR_PASSWORD'],
        ];

        foreach ($comptes as [, , $motDePasse, $variable]) {
            if (strlen((string) $motDePasse) < 8) {
                $this->error("{$variable} doit contenir au moins 8 caractères dans le fichier .env.");
                return self::FAILURE;
            }
        }

        foreach ($comptes as $role => [$nom, $email, $motDePasse]) {
            $compte = User::firstOrNew(['email' => $email]);
            $compte->fill(['name' => $compte->name ?? $nom, 'role' => $role, 'actif' => true, 'password' => $motDePasse])->save();
            $compte->tokens()->delete();   // les téléphones déjà connectés devront se reconnecter
            $this->info("{$email} : mot de passe mis à jour.");
        }

        return self::SUCCESS;
    }
}
