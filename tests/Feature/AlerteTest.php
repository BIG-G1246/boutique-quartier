<?php

namespace Tests\Feature;

use App\Services\Alertes;
use Tests\TestCase;

// La cloche : produits à refaire, notifications du PC et du téléphone, nouvelle version
class AlerteTest extends TestCase
{
    private function troisProduits(): void
    {
        $this->produit(['nom' => 'Sucre', 'stock' => 3]);
        $this->produit(['nom' => 'Savon', 'stock' => 0]);
        $this->produit(['nom' => 'Lait', 'stock' => 9]);
        $this->produit(['nom' => 'Ancien', 'stock' => 0, 'actif' => false]);
    }

    public function test_la_page_ouverte_recoit_les_produits_a_refaire(): void
    {
        $this->troisProduits();
        $adresse = Alertes::adresse($this->gerant());

        $this->getJson($adresse)->assertOk()->assertJsonCount(2)
            ->assertJsonPath('0.nom', 'Savon')->assertJsonPath('0.etat', 'epuise')
            ->assertJsonPath('1.nom', 'Sucre')->assertJsonPath('1.etat', 'bas')->assertJsonPath('1.detail', 'Reste 3')
            ->assertCookieMissing(config('session.cookie'));   // ne prolonge pas la connexion

        $this->getJson(str_replace('langue=fr', 'langue=ln', $adresse))->assertForbidden();
        $this->travel(config('session.lifetime') + 1)->minutes();
        $this->getJson($adresse)->assertForbidden();
    }

    public function test_un_compte_ferme_ne_recoit_plus_rien(): void
    {
        $user = $this->vendeur();
        $adresse = Alertes::adresse($user);
        $user->forceFill(['actif' => false])->save();

        $this->getJson($adresse)->assertForbidden();
    }

    public function test_le_telephone_recoit_les_memes_alertes(): void
    {
        $this->troisProduits();
        $this->getJson('/api/alertes')->assertUnauthorized();
        $this->withToken($this->vendeur()->createToken('mobile')->plainTextToken)->getJson('/api/alertes')
            ->assertOk()->assertJsonCount(2)->assertJsonPath('0.stock', 0);
    }

    public function test_boutique_exe_lit_les_alertes_avec_sa_cle(): void
    {
        $this->troisProduits();
        $this->get('/api/pc/alertes', ['X-Boutique-Pc' => ''])->assertForbidden();   // aucune clé réglée

        config(['boutique.cle_pc' => 'secret']);
        $this->get('/api/pc/alertes')->assertForbidden();
        $this->assertMatchesRegularExpression('/^\d+\tepuise\tSavon\n\d+\tbas\tSucre$/',
            $this->get('/api/pc/alertes', ['X-Boutique-Pc' => 'secret'])->assertOk()->getContent());
    }

    public function test_la_nouvelle_version_est_proposee_au_gerant_sur_le_pc(): void
    {
        $fichier = tempnam(sys_get_temp_dir(), 'version');
        file_put_contents($fichier, "2.0.99\n");
        config(['boutique.pc' => true, 'boutique.nouvelle_version' => $fichier]);
        $gerant = $this->gerant();

        $this->actingAs($gerant)->get('/produits')->assertSee('Nouvelle version disponible')->assertSee('2.0.99');
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.30'])->get('/produits')->assertDontSee('Nouvelle version disponible');
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->actingAs($this->vendeur())->get('/produits')->assertDontSee('Nouvelle version disponible');

        file_put_contents($fichier, '<script>');
        $this->actingAs($gerant)->get('/produits')->assertDontSee('Nouvelle version disponible');
        unlink($fichier);
    }
}
