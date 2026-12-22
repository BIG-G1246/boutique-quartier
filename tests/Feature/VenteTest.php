<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Vente;
use Tests\TestCase;

class VenteTest extends TestCase
{
    public function test_une_vente_baisse_le_stock_et_garde_les_prix_du_jour(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->vendeur());

        $this->vendre($produit, 4)->assertSessionHasNoErrors();
        $produit->refresh()->update(['prix_achat' => 900, 'prix_vente' => 1500]);

        $vente = Vente::first();
        $this->assertSame(6, $produit->stock);
        $this->assertSame(4000, (int) $vente->total);
        $this->assertSame(1000, $vente->lignes[0]->benefice());   // (1000 - 750) x 4
    }

    public function test_on_ne_vend_pas_plus_que_le_stock(): void
    {
        $produit = $this->produit(['stock' => 3]);
        $this->actingAs($this->vendeur());

        // Le même produit sur deux lignes : c'est la somme qui compte
        $this->post('/ventes', ['type_paiement' => 'comptant', 'lignes' => [
            ['produit_id' => $produit->id, 'quantite' => 2],
            ['produit_id' => $produit->id, 'quantite' => 2],
        ]])->assertSessionHasErrors('lignes');

        $this->assertSame(3, $produit->refresh()->stock);
        $this->assertSame(0, Vente::count());
        $this->assertSame(1, $produit->mouvements()->count());
    }

    public function test_apres_une_erreur_les_lignes_restent_dans_le_formulaire(): void
    {
        $produit = $this->produit(['stock' => 1]);
        $this->actingAs($this->vendeur());

        // Ligne n° 0 retirée à l'écran : la numérotation commence à 1
        $this->from('/ventes/creer')->followingRedirects()->post('/ventes', ['type_paiement' => 'comptant', 'lignes' => [
            1 => ['produit_id' => $produit->id, 'quantite' => 5],
        ]])->assertSee('const anciennes = [{', false);
    }

    public function test_une_vente_a_credit_exige_un_client(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->vendeur());

        $this->post('/ventes', ['type_paiement' => 'credit', 'lignes' => [['produit_id' => $produit->id, 'quantite' => 1]]])
            ->assertSessionHasErrors('client_id');
    }

    public function test_dette_et_paiements(): void
    {
        $produit = $this->produit();
        $client  = Client::create(['nom' => 'Mama Odette']);
        $this->actingAs($this->vendeur());
        $this->vendre($produit, 3, $client);

        $this->post("/clients/{$client->id}/paiements", ['montant' => 3001, 'mode_paiement' => 'especes'])->assertSessionHasErrors('montant');
        $this->post("/clients/{$client->id}/paiements", ['montant' => 1000, 'mode_paiement' => 'mtn_momo'])->assertSessionHasNoErrors();

        $this->assertSame(2000, $client->refresh()->dette());
    }

    public function test_une_vente_envoyee_deux_fois_n_est_comptee_qu_une_fois(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->vendeur());
        $vente = [
            'reference'     => '0b9f3c52-7f7e-4b6a-9d53-1f0c7a5f2e11',
            'faite_le'      => now()->subHours(3)->toIso8601ZuluString(),   // faite hors ligne il y a 3 heures
            'type_paiement' => 'comptant',
            'lignes'        => [['produit_id' => $produit->id, 'quantite' => 2]],
        ];

        $id = $this->postJson('/ventes', $vente)->assertOk()->json('id');
        $this->postJson('/ventes', $vente)->assertOk()->assertJson(['id' => $id]);

        $this->assertSame(1, Vente::count());
        $this->assertSame(8, $produit->refresh()->stock);
        $this->assertSame(now()->subHours(3)->format('d/m/Y H:i'), Vente::first()->date_vente->format('d/m/Y H:i'));
    }

    public function test_une_vente_hors_ligne_refusee_explique_pourquoi(): void
    {
        $produit = $this->produit(['stock' => 1]);
        $this->actingAs($this->vendeur());

        $this->postJson('/ventes', ['type_paiement' => 'comptant', 'lignes' => [['produit_id' => $produit->id, 'quantite' => 2]]])
            ->assertUnprocessable()->assertJsonValidationErrors('lignes');
    }

    public function test_le_ticket_montre_la_vente(): void
    {
        $produit = $this->produit();
        $client  = Client::create(['nom' => 'Mama Odette']);
        $this->actingAs($this->vendeur());
        $this->vendre($produit, 3, $client)->assertSessionHas('ticket');

        $this->get('/ventes/' . Vente::first()->id . '/ticket')->assertOk()
            ->assertSeeInOrder(['Mama Odette', 'Riz 1 kg', '3 × 1 000', '3 000 FCFA', 'crédit']);
    }

    public function test_le_jeton_demande_une_connexion(): void
    {
        $this->getJson('/jeton')->assertUnauthorized();
    }
}
