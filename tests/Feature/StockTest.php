<?php

namespace Tests\Feature;

use App\Models\Fournisseur;
use App\Models\Produit;
use Tests\TestCase;

class StockTest extends TestCase
{
    private function mouvement(Produit $produit, array $donnees)
    {
        return $this->post("/produits/{$produit->id}/stock", $donnees);
    }

    public function test_reapprovisionnement(): void
    {
        $produit     = $this->produit();
        $fournisseur = Fournisseur::create(['nom' => 'Grossiste', 'telephone' => '060000000']);
        $gerant      = $this->gerant();
        $this->actingAs($gerant);

        $this->mouvement($produit, ['type' => 'entree', 'quantite' => 20, 'prix_achat' => 800, 'fournisseur_id' => $fournisseur->id])
            ->assertSessionHasNoErrors();

        $produit->refresh();
        $this->assertSame(30, $produit->stock);
        $this->assertSame(800, $produit->prix_achat);
        $this->assertDatabaseHas('mouvements_stock', [
            'produit_id' => $produit->id, 'type' => 'entree', 'quantite' => 20, 'stock_apres' => 30,
            'user_id' => $gerant->id, 'fournisseur_id' => $fournisseur->id,
        ]);
    }

    public function test_perte_et_inventaire(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->gerant());

        $this->mouvement($produit, ['type' => 'perte', 'quantite' => 11])->assertSessionHasErrors('quantite');
        $this->mouvement($produit, ['type' => 'perte', 'quantite' => 2])->assertSessionHasNoErrors();
        $this->assertSame(8, $produit->refresh()->stock);

        $this->mouvement($produit, ['type' => 'inventaire', 'quantite' => 5])->assertSessionHasNoErrors();
        $this->assertSame(5, $produit->refresh()->stock);
        $this->assertDatabaseHas('mouvements_stock', ['type' => 'inventaire', 'quantite' => -3, 'stock_apres' => 5]);
    }

    public function test_l_historique_correspond_toujours_au_stock(): void
    {
        $this->actingAs($this->gerant());
        $this->post('/produits', ['nom' => 'Sucre', 'categorie' => 'alimentaire', 'prix_achat' => 950, 'prix_vente' => 1200, 'stock' => 12, 'seuil_alerte' => 2])
            ->assertSessionHasNoErrors();
        $produit = Produit::first();

        $this->vendre($produit, 5);
        $this->mouvement($produit, ['type' => 'entree', 'quantite' => 7]);
        $this->mouvement($produit, ['type' => 'perte', 'quantite' => 1]);

        $this->assertSame(13, $produit->refresh()->stock);
        $this->assertSame(13, (int) $produit->mouvements()->sum('quantite'));
    }

    public function test_modifier_un_produit_ne_touche_pas_au_stock(): void
    {
        $produit = $this->produit();
        $this->actingAs($this->gerant());

        $this->put("/produits/{$produit->id}", ['nom' => 'Riz parfumé', 'categorie' => 'alimentaire', 'prix_achat' => 750, 'prix_vente' => 1100, 'stock' => 999, 'seuil_alerte' => 3])
            ->assertSessionHasNoErrors();

        $produit->refresh();
        $this->assertSame('Riz parfumé', $produit->nom);
        $this->assertSame(10, $produit->stock);
    }
}
