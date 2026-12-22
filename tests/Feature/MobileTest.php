<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Tests\TestCase;

class MobileTest extends TestCase
{
    private function jeton(User $user): string
    {
        return $this->postJson('/api/connexion', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('jeton');
    }

    public function test_connexion_refusee_sans_bon_mot_de_passe_ni_jeton(): void
    {
        $this->postJson('/api/connexion', ['email' => $this->vendeur()->email, 'password' => 'faux'])->assertUnprocessable();
        $this->getJson('/api/boutique')->assertUnauthorized();
    }

    public function test_le_vendeur_ne_recoit_ni_chiffres_ni_prix_d_achat(): void
    {
        $this->produit(['prix_achat' => 777]);

        $this->withToken($this->jeton($this->vendeur()))->getJson('/api/boutique')->assertOk()
            ->assertJsonPath('chiffres', null)
            ->assertJsonPath('produits.0.prix', 1000)
            ->assertDontSee('777');
    }

    public function test_vente_client_et_paiement_depuis_le_telephone(): void
    {
        $produit = $this->produit();
        $this->withToken($this->jeton($this->gerant()));

        $client = $this->postJson('/api/clients', ['nom' => 'Tante Rose'])->assertCreated()->json('id');
        $this->postJson('/api/ventes', [
            'reference' => '0b9f3c52-7f7e-4b6a-9d53-1f0c7a5f2e11', 'type_paiement' => 'credit', 'client_id' => $client,
            'lignes'    => [['produit_id' => $produit->id, 'quantite' => 4]],
        ])->assertOk();
        $this->postJson("/api/clients/{$client}/paiements", ['montant' => 1500, 'mode_paiement' => 'mtn_momo'])
            ->assertOk()->assertJson(['dette' => 2500]);

        $this->assertSame(6, $produit->refresh()->stock);
        $this->assertSame(2500, Client::find($client)->dette());
        $this->getJson('/api/ventes')->assertOk()->assertJsonPath('0.lignes.0.nom', 'Riz 1 kg');
        $this->getJson('/api/boutique')->assertJsonPath('chiffres.benefice', 1000)->assertJsonPath('clients.0.dette', 2500);
    }

    public function test_la_deconnexion_annule_le_jeton(): void
    {
        $this->withToken($this->jeton($this->vendeur()))->postJson('/api/deconnexion')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
