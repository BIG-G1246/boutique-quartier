<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ComptesTest extends TestCase
{
    public function test_les_mots_de_passe_viennent_du_fichier_env(): void
    {
        config(['boutique.gerant_password' => 'nouveau-gerant', 'boutique.vendeur_password' => 'nouveau-vendeur']);
        $this->artisan('comptes:motdepasse')->assertSuccessful();

        $this->assertTrue(Hash::check('nouveau-gerant', User::where('email', 'gerant@boutique.cg')->value('password')));
        $this->assertSame('vendeur', User::where('email', 'vendeur@boutique.cg')->value('role'));
    }

    public function test_un_mot_de_passe_vide_est_refuse(): void
    {
        config(['boutique.gerant_password' => '', 'boutique.vendeur_password' => '']);
        $this->artisan('comptes:motdepasse')->assertFailed();
        $this->assertSame(0, User::count());
    }
}
