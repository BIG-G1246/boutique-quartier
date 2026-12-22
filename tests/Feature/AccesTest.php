<?php

namespace Tests\Feature;

use Tests\TestCase;

class AccesTest extends TestCase
{
    public function test_un_visiteur_doit_se_connecter(): void
    {
        $this->get('/')->assertOk();
        $this->get('/produits')->assertRedirect('/connexion');
        $this->get('/stock')->assertRedirect('/connexion');
    }

    public function test_connexion_et_mauvais_mot_de_passe(): void
    {
        $gerant = $this->gerant();   // mot de passe de la fabrique : « password »

        $this->post('/connexion', ['email' => $gerant->email, 'password' => 'faux'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/connexion', ['email' => $gerant->email, 'password' => 'password'])->assertRedirect('/tableau-de-bord');
        $this->assertAuthenticatedAs($gerant);
    }

    public function test_le_vendeur_n_ouvre_pas_les_pages_du_gerant(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->vendeur());

        foreach (['/tableau-de-bord', '/rapports', '/fournisseurs', '/stock', "/produits/{$produit->id}/stock", '/produits/creer'] as $page) {
            $this->get($page)->assertForbidden();
        }
        $this->post("/produits/{$produit->id}/stock", ['type' => 'entree', 'quantite' => 5])->assertForbidden();
        $this->assertSame(10, $produit->refresh()->stock);
    }

    public function test_le_vendeur_ne_voit_ni_prix_d_achat_ni_benefice(): void
    {
        $produit = $this->produit(['prix_achat' => 777]);
        $this->actingAs($this->vendeur());
        $this->vendre($produit, 1);

        $this->get('/produits')->assertOk()->assertDontSee('777');
        $this->get('/ventes/' . \App\Models\Vente::first()->id)->assertOk()->assertDontSee('Bénéfice');
    }

    public function test_toutes_les_pages_s_ouvrent_dans_les_deux_langues(): void
    {
        $this->seed();
        $this->seed(\Database\Seeders\DemoSeeder::class);
        $this->actingAs(\App\Models\User::where('role', 'gerant')->first());
        [$p, $v, $c, $f] = [\App\Models\Produit::min('id'), \App\Models\Vente::min('id'), \App\Models\Client::min('id'), \App\Models\Fournisseur::min('id')];

        foreach (['fr', 'ln'] as $langue) {
            $this->withSession(['locale' => $langue]);
            foreach (['/', '/tableau-de-bord', '/produits', '/produits?q=riz&categorie=alimentaire', '/produits/creer', "/produits/{$p}/modifier",
                "/produits/{$p}/stock", '/produits/archives', '/stock', '/stock?type=vente', '/ventes', '/ventes/creer', "/ventes/{$v}", "/ventes/{$v}/ticket", '/ventes/en-attente',
                '/clients', "/clients/{$c}", '/clients/creer', '/fournisseurs', "/fournisseurs/{$f}", "/fournisseurs/{$f}/edit", '/rapports'] as $page) {
                $this->assertSame(200, $this->get($page)->status(), "{$langue} {$page}");
            }
        }
    }

    public function test_des_filtres_mal_formes_ne_font_pas_planter_les_pages(): void
    {
        $this->actingAs($this->gerant());

        foreach (['/produits?q[]=a', '/produits?categorie[]=a', '/clients?q[]=a', '/ventes?du[]=a', '/rapports?du[]=a', '/stock?type[]=a'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_aucune_page_ne_depend_d_internet(): void
    {
        $this->get('/')->assertDontSee('cdn.')->assertSee('css/bootstrap-icons.min.css');
        $this->assertFileExists(public_path('css/fonts/bootstrap-icons.woff2'));
    }
}
