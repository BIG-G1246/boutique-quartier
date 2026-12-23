<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Cloture;
use App\Models\Depense;
use App\Models\User;
use App\Models\Vente;
use Tests\TestCase;

class GestionTest extends TestCase
{
    public function test_annuler_une_vente_remet_le_stock_et_corrige_les_chiffres(): void
    {
        $produit = $this->produit();
        $client  = Client::create(['nom' => 'Tante Rose']);
        $this->actingAs($this->gerant());
        $this->vendre($produit, 4, $client);
        $this->vendre($produit, 1);
        $vente = Vente::where('type_paiement', 'credit')->first();
        $this->assertSame(4000, $client->dette());

        $this->post("/ventes/{$vente->id}/annuler", [])->assertSessionHasErrors('motif');
        $this->post("/ventes/{$vente->id}/annuler", ['motif' => 'Mauvais client'])->assertSessionHasNoErrors();

        $this->assertSame(9, $produit->refresh()->stock);
        $this->assertSame(0, $client->dette());
        $this->assertDatabaseHas('mouvements_stock', ['type' => 'annulation', 'quantite' => 4, 'vente_id' => $vente->id]);
        $this->get('/tableau-de-bord')->assertViewHas('ventesJour', 1000)->assertViewHas('dettes', 0)->assertViewHas('benefice', 250);
        $this->get('/rapports')->assertViewHas('annulees', 1)->assertViewHas('benefice', 250)
            ->assertViewHas('parVendeur', fn ($v) => (int) $v->sum('montant') === 1000);
        $this->get('/ventes')->assertViewHas('totaux', fn ($t) => (int) $t->nb === 1)->assertSee('Annulée');
        $this->get("/clients/{$client->id}")->assertViewHas('totalMois', 0);
        $this->get("/ventes/{$vente->id}/ticket")->assertSee('Vente annulée');

        // Une deuxième annulation ne rend pas le stock deux fois
        $this->post("/ventes/{$vente->id}/annuler", ['motif' => 'encore'])->assertSessionHasErrors('motif');
        $this->assertSame(9, $produit->refresh()->stock);
    }

    public function test_une_vente_a_credit_deja_payee_ne_s_annule_pas(): void
    {
        $produit = $this->produit();
        $client  = Client::create(['nom' => 'Tante Rose']);
        $this->actingAs($this->gerant());
        $this->vendre($produit, 4, $client);
        $this->post("/clients/{$client->id}/paiements", ['montant' => 500, 'mode_paiement' => 'especes']);

        $this->post('/ventes/' . Vente::first()->id . '/annuler', ['motif' => 'Erreur'])->assertSessionHasErrors('motif');
        $this->assertNull(Vente::first()->annulee_le);
        $this->assertSame(6, $produit->refresh()->stock);
    }

    public function test_le_vendeur_n_a_acces_ni_a_l_annulation_ni_a_la_gestion(): void
    {
        $this->actingAs($this->vendeur());
        $this->vendre($this->produit(), 1);

        $this->post('/ventes/' . Vente::first()->id . '/annuler', ['motif' => 'x'])->assertForbidden();
        foreach (['/caisse', '/equipe', '/equipe/create', '/ma-boutique', '/rapports/export'] as $page) {
            $this->get($page)->assertForbidden();
        }
        $this->post('/depenses', [])->assertForbidden();
        $this->post('/equipe', [])->assertForbidden();
        $this->get('/ventes/' . Vente::first()->id)->assertOk()->assertDontSee('Annuler la vente');
    }

    public function test_la_caisse_compte_seulement_les_especes(): void
    {
        $produit = $this->produit(['stock' => 100]);
        $client  = Client::create(['nom' => 'Tante Rose']);
        $this->actingAs($this->gerant());
        $this->vendre($produit, 5);                 // 5000 en espèces
        $this->vendre($produit, 3, $client);        // 3000 à crédit : rien dans la caisse
        $this->post('/ventes', ['type_paiement' => 'comptant', 'mode_paiement' => 'mtn_momo', 'lignes' => [['produit_id' => $produit->id, 'quantite' => 2]]]);
        $this->post("/clients/{$client->id}/paiements", ['montant' => 1000, 'mode_paiement' => 'especes']);
        $jour = today()->toDateString();
        $this->post('/depenses', ['jour' => $jour, 'categorie' => 'transport', 'libelle' => 'Taxi', 'montant' => 700, 'mode_paiement' => 'especes'])->assertSessionHasNoErrors();
        $this->post('/depenses', ['jour' => $jour, 'categorie' => 'retrait', 'libelle' => 'Maison', 'montant' => 300, 'mode_paiement' => 'especes']);

        $this->post('/caisse', ['jour' => $jour, 'fond' => 10000, 'compte' => 14500])->assertSessionHasNoErrors();
        $cloture = Cloture::first();
        $this->assertSame(15000, $cloture->attendu);   // 10000 + 5000 + 1000 - 700 - 300
        $this->assertSame(-500, $cloture->ecart());
        $this->get('/caisse')->assertOk()->assertSee('Il manque 500 FCFA')->assertViewHas('modes', fn ($m) => $m['mtn_momo']['solde'] === 2000);

        // Clôturer de nouveau remplace la clôture du jour
        $this->post('/caisse', ['jour' => $jour, 'fond' => 10000, 'compte' => 15000]);
        $this->assertSame(1, Cloture::count());
        $this->assertSame(0, Cloture::first()->ecart());

        // Le retrait du gérant sort de la caisse, mais n'est pas une charge
        $this->get('/rapports')->assertViewHas('charges', 700)->assertViewHas('resultat', 2500 - 700);

        $this->delete('/depenses/' . Depense::first()->id);
        $this->get('/caisse')->assertSee('a changé depuis la clôture');
    }

    public function test_une_vente_annulee_plus_tard_est_un_remboursement_du_jour(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->gerant());
        $hier = today()->subDay();
        $this->travelTo($hier->copy()->setTime(10, 0), fn () => $this->vendre($produit, 2));
        $this->post('/ventes/' . Vente::first()->id . '/annuler', ['motif' => 'Produit rendu']);

        $this->assertSame(2000, Cloture::mouvements($hier->toDateString())['especes']['solde']);
        $this->assertSame(-2000, Cloture::mouvements(today()->toDateString())['especes']['solde']);
        $this->get('/caisse')->assertOk();
        $this->get('/caisse?jour=2999-01-01')->assertViewHas('jour', today()->toDateString());
    }

    public function test_un_compte_desactive_perd_l_acces_tout_de_suite(): void
    {
        $gerant = $this->gerant();
        $this->actingAs($gerant)->post('/equipe', ['name' => 'Awa', 'email' => 'awa@boutique.cg', 'role' => 'vendeur', 'password' => 'motdepasse9'])->assertSessionHasNoErrors();
        $awa   = User::where('email', 'awa@boutique.cg')->first();
        $jeton = $awa->createToken('mobile')->plainTextToken;

        // Une session neuve à chaque changement de personne, comme sur deux appareils
        $this->flushSession();
        $this->actingAs($awa)->get('/produits')->assertOk();
        $this->flushSession();
        $this->actingAs($gerant)->put("/equipe/{$awa->id}", ['name' => 'Awa', 'email' => 'awa@boutique.cg', 'role' => 'vendeur'])->assertSessionHasNoErrors();

        $this->flushSession();
        $this->actingAs($awa->refresh())->get('/produits')->assertRedirect('/connexion');
        $this->post('/connexion', ['email' => 'awa@boutique.cg', 'password' => 'motdepasse9'])->assertSessionHasErrors('email');
        $this->postJson('/api/connexion', ['email' => 'awa@boutique.cg', 'password' => 'motdepasse9'])->assertUnprocessable();
        $this->app['auth']->forgetGuards();
        $this->withToken($jeton)->getJson('/api/boutique')->assertUnauthorized();
    }

    public function test_le_gerant_ne_peut_pas_se_retirer_ses_droits(): void
    {
        $gerant = $this->gerant();
        $this->actingAs($gerant)->put("/equipe/{$gerant->id}", ['name' => 'Moi', 'email' => $gerant->email, 'role' => 'vendeur']);

        $this->assertSame('gerant', $gerant->refresh()->role);
        $this->assertTrue($gerant->actif);
    }

    public function test_chacun_change_son_mot_de_passe(): void
    {
        $vendeur = $this->vendeur();
        $this->actingAs($vendeur);
        $nouveau = ['password' => 'nouveau-mdp', 'password_confirmation' => 'nouveau-mdp'];

        $this->put('/mon-compte', ['actuel' => 'faux'] + $nouveau)->assertSessionHasErrors('actuel');
        $this->put('/mon-compte', ['actuel' => 'password'] + $nouveau)->assertSessionHasNoErrors();
        $this->get('/mon-compte')->assertOk();   // la personne reste connectée sur cet appareil
        $this->assertTrue(password_verify('nouveau-mdp', $vendeur->refresh()->password));
    }

    public function test_les_informations_de_la_boutique_changent_le_ticket_et_l_accueil(): void
    {
        $this->actingAs($this->gerant());
        $this->put('/ma-boutique', ['nom' => 'Chez Rose', 'adresse' => 'Bacongo', 'telephone' => '06 123 45 67', 'horaires' => '7 h à 21 h', 'message' => 'Merci beaucoup'])->assertSessionHasNoErrors();
        $this->vendre($this->produit(), 1);

        $this->get('/ventes/' . Vente::first()->id . '/ticket')->assertSee('Chez Rose')->assertSee('Bacongo')->assertSee('Merci beaucoup');
        $this->get('/')->assertSee('Chez Rose')->assertSee('7 h à 21 h')->assertSee('tel:061234567');
    }

    public function test_rappel_whatsapp_seulement_avec_une_dette_et_un_telephone(): void
    {
        $client = Client::create(['nom' => 'Tante Rose', 'telephone' => '06 123 45 67']);
        $this->actingAs($this->vendeur());
        $this->assertNull($client->rappelWhatsApp());
        $this->vendre($this->produit(), 2, $client);

        $this->assertStringStartsWith('https://wa.me/242061234567?text=Bonjour%20Tante%20Rose', $client->rappelWhatsApp());
        $this->assertStringStartsWith('https://wa.me/33612345678?', $client->fill(['telephone' => '+33 6 12 34 56 78'])->rappelWhatsApp());
        $this->get("/clients/{$client->id}")->assertSee('https://wa.me/242061234567', false);
    }

    public function test_le_fichier_excel_neutralise_les_formules(): void
    {
        $client = Client::create(['nom' => '=1+1']);
        $this->actingAs($this->gerant());
        $this->vendre($this->produit(), 2, $client);

        $contenu = $this->get('/rapports/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('"Riz 1 kg";2;1000;2000;', $contenu);
        $this->assertStringContainsString("'=1+1", $contenu);
    }
}
