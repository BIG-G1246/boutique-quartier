<?php

namespace Tests\Feature;

use Tests\TestCase;

class BeneficeTest extends TestCase
{
    public function test_benefice_du_rapport_et_du_tableau_de_bord(): void
    {
        $riz  = $this->produit();                                             // gagne 250 par unité
        $pain = $this->produit(['nom' => 'Pain', 'prix_achat' => 120, 'prix_vente' => 100]);   // vendu à perte : -20
        $this->actingAs($this->gerant());
        $this->vendre($riz, 4);
        $this->vendre($pain, 5);

        foreach (['/rapports', '/tableau-de-bord'] as $page) {
            $this->get($page)->assertOk()->assertViewHas('benefice', 900)->assertViewHas('sansCout', 0);
        }
    }

    public function test_un_prix_d_achat_inconnu_est_signale_puis_complete(): void
    {
        $produit = $this->produit(['prix_achat' => null]);
        $this->actingAs($this->gerant());
        $this->vendre($produit, 2);

        $this->get('/rapports')->assertViewHas('benefice', 0)->assertViewHas('sansCout', 2000)->assertSee('Calcul incomplet');

        $fiche = ['nom' => 'Riz', 'categorie' => 'alimentaire', 'prix_achat' => 700, 'prix_vente' => 1000, 'seuil_alerte' => 3];
        $this->put("/produits/{$produit->id}", $fiche);
        $this->get('/rapports')->assertViewHas('sansCout', 2000);   // case non cochée : on ne touche pas au passé

        $this->put("/produits/{$produit->id}", $fiche + ['completer_ventes' => 1]);
        $this->get('/rapports')->assertViewHas('benefice', 600)->assertViewHas('sansCout', 0);
    }
}
