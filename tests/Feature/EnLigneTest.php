<?php

namespace Tests\Feature;

use Tests\TestCase;

class EnLigneTest extends TestCase
{
    public function test_les_essais_sur_un_compte_sont_limites_meme_depuis_plusieurs_appareils(): void
    {
        $email = $this->gerant()->email;
        for ($i = 1; $i <= 30; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$i}"])
                ->postJson('/api/connexion', ['email' => $email, 'password' => 'faux'])->assertUnprocessable();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.99'])
            ->postJson('/api/connexion', ['email' => $email, 'password' => 'password'])->assertTooManyRequests();
    }

    public function test_sans_hebergeur_l_en_tete_de_proxy_est_ignore(): void
    {
        $this->get('/connexion', ['X-Forwarded-Proto' => 'https'])->assertOk()->assertDontSee('https://localhost');
    }

    public function test_en_ligne_toute_visite_passe_en_https(): void
    {
        $this->get('http://localhost/conditions')->assertOk()->assertHeaderMissing('Strict-Transport-Security');

        config(['boutique.forcer_https' => true]);
        $this->get('http://localhost/conditions?a=1')->assertStatus(301)->assertRedirect('https://localhost/conditions?a=1');
        $this->post('http://localhost/api/connexion')->assertStatus(308);
        $this->get('https://localhost/conditions')->assertOk()->assertHeader('Strict-Transport-Security');
    }

    public function test_seules_les_pages_publiques_sont_proposees_aux_moteurs_de_recherche(): void
    {
        foreach (['/', '/confidentialite', '/conditions'] as $page) {
            $this->get($page)->assertOk()->assertSee('<meta name="description"', false)->assertSee('img/apercu.jpg')
                ->assertSee('bandeau-cookies')->assertDontSee('noindex');
        }
        $this->get('/connexion')->assertSee('noindex');
        $this->get('/page-absente')->assertNotFound()->assertSee('noindex');

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /')->assertSee('sitemap.xml');
        $sitemap = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertCount(3, $sitemap->url);

        // Installée sur un PC : rien à référencer, et pas de bandeau
        $this->gerant();
        config(['boutique.pc' => true]);
        $this->get('/robots.txt')->assertDontSee('Allow');
        $this->get('/')->assertDontSee('bandeau-cookies');
    }
}
