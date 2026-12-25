<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Produit;
use App\Models\User;
use App\Services\ImportXampp;
use App\Services\RetrouverPhotos;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

// La boutique installée avec le Setup Windows : premier démarrage, reprise de XAMPP, sauvegardes
class SetupPcTest extends TestCase
{
    private string $dossier;

    protected function setUp(): void
    {
        parent::setUp();
        config(['boutique.pc' => true]);
        $this->dossier = sys_get_temp_dir() . '/boutique-test-' . uniqid();
        File::makeDirectory($this->dossier);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dossier);
        parent::tearDown();
    }

    private function compte(array $valeurs = []): array
    {
        return $valeurs + [
            'depart' => 'vide', 'boutique' => 'Chez Money', 'name' => 'Money', 'email' => 'Money@Boutique.cg',
            'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
        ];
    }

    public function test_le_premier_demarrage_cree_le_gerant_une_seule_fois(): void
    {
        $this->get('/')->assertRedirect('/demarrage');
        $this->get('/connexion')->assertRedirect('/demarrage');
        $this->get('/demarrage')->assertOk()->assertSee('Bienvenue dans votre boutique');

        $this->post('/demarrage', $this->compte(['password_confirmation' => 'autre']))->assertSessionHasErrors('password');
        $this->post('/demarrage', $this->compte())->assertRedirect('/tableau-de-bord');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'money@boutique.cg', 'role' => 'gerant']);
        $this->assertSame(0, Produit::count());
        $this->get('/tableau-de-bord')->assertOk()->assertSee('Chez Money');

        $this->get('/demarrage')->assertNotFound();
        $this->post('/demarrage', $this->compte(['email' => 'autre@boutique.cg']))->assertNotFound();
        $this->assertSame(1, User::count());

        // La connexion accepte les majuscules, et une personne connectée ne reste pas sur la page de connexion
        $this->post('/deconnexion');
        $this->post('/connexion', ['email' => 'MONEY@boutique.cg', 'password' => 'motdepasse1'])->assertRedirect('/tableau-de-bord');
    }

    public function test_un_autre_appareil_ne_peut_pas_faire_le_premier_demarrage(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.30']);
        $this->get('/demarrage')->assertForbidden();
        $this->post('/demarrage', $this->compte())->assertForbidden();
        $this->assertSame(0, User::count());
    }

    public function test_sans_le_setup_la_page_de_demarrage_n_existe_pas(): void
    {
        config(['boutique.pc' => false]);
        $this->get('/demarrage')->assertNotFound();
        $this->get('/')->assertOk();
    }

    public function test_un_vendeur_connecte_va_aux_produits_s_il_ouvre_la_connexion(): void
    {
        $this->actingAs($this->vendeur())->get('/connexion')->assertRedirect('/produits');
    }

    public function test_reprendre_une_boutique_de_la_version_1(): void
    {
        $source = $this->ancienneBoutique();
        $photo = public_path('photos/produits/test-reprise.jpg');

        $copies = app(ImportXampp::class)->importer($source);
        $resultat = app(RetrouverPhotos::class)->chercher($source, [$this->dossier]);
        $this->assertSame(['retrouvees' => 0, 'manquantes' => 2], $resultat);
        $this->assertDatabaseHas('produits', ['id' => 3, 'photo' => null]);

        // Le dossier arrive plus tard : la photo revient, où qu'elle soit rangée
        File::makeDirectory($this->dossier . '/copie du projet/public/photos/produits', recursive: true);
        File::put($this->dossier . '/copie du projet/public/photos/produits/test-reprise.jpg', 'image');
        $resultat = app(RetrouverPhotos::class)->chercher($source, ['/dossier/absent', $this->dossier]);
        $this->assertSame(['retrouvees' => 1, 'manquantes' => 1], $resultat);
        $this->assertFileExists($photo);
        $this->assertDatabaseHas('produits', ['id' => 3, 'photo' => 'test-reprise.jpg']);
        File::delete($photo);

        $this->assertSame([2, 1, 2], [$copies['produits'], $copies['clients'], $copies['ventes']]);
        $this->assertSame(1500, Client::first()->dette());
        $this->assertDatabaseHas('ventes', ['id' => 7, 'mode_paiement' => 'especes']);
        $this->assertDatabaseHas('ventes', ['id' => 8, 'mode_paiement' => null]);
        $this->assertDatabaseHas('mouvements_stock', ['produit_id' => 3, 'type' => 'initial', 'stock_apres' => 12]);
        $this->assertDatabaseHas('produits', ['id' => 4, 'photo' => null]);

        // Le même mot de passe marche, et les nouvelles ventes suivent les anciennes
        $this->post('/connexion', ['email' => 'gerant@boutique.cg', 'password' => 'ancien-mdp'])->assertRedirect('/tableau-de-bord');
        $this->vendre(Produit::find(3), 1)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('ventes', ['id' => 9]);
        $this->assertSame(2, $source->table('ventes')->count());
    }

    public function test_chercher_les_photos_est_reserve_au_gerant_sur_ce_pc(): void
    {
        $this->actingAs($this->gerant())->get('/ma-boutique')->assertOk()->assertSee('Retrouver mes photos');
        $this->post('/ma-boutique/photos', ['base' => 'boutique', 'dossier' => '"/dossier/absent"'])->assertSessionHasErrors('dossier');
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.30'])->post('/ma-boutique/photos')->assertForbidden();

        $this->flushSession();
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->actingAs($this->vendeur())->post('/ma-boutique/photos')->assertForbidden();

        config(['boutique.pc' => false]);
        $this->flushSession();
        $this->actingAs($this->gerant())->post('/ma-boutique/photos')->assertForbidden();
        $this->get('/ma-boutique')->assertDontSee('Retrouver mes photos');
    }

    public function test_une_base_qui_n_est_pas_une_boutique_est_refusee(): void
    {
        $this->expectExceptionMessage("Cette base n'est pas celle de la Boutique de quartier.");
        app(ImportXampp::class)->importer($this->baseSqlite('vide'));
    }

    public function test_l_ouverture_garde_une_copie_par_jour_et_quatorze_au_plus(): void
    {
        foreach (range(1, 20) as $jour) {
            File::put(sprintf('%s/boutique-2026-01-%02d.sqlite', $this->dossier, $jour), '');
        }
        $this->baseSqlite('boutique');
        config(['database.default' => 'boutique', 'database.connections.sqlite.database' => $this->dossier . '/boutique.sqlite']);
        $this->artisan('boutique:demarrer', ['sauvegardes' => $this->dossier])->assertSuccessful();   // base neuve : rien à copier
        $this->assertCount(20, glob($this->dossier . '/boutique-*.sqlite'));

        User::create(['name' => 'Money', 'email' => 'm@b.cg', 'password' => 'motdepasse1', 'role' => 'gerant']);
        $this->artisan('boutique:demarrer', ['sauvegardes' => $this->dossier])->assertSuccessful();
        $this->artisan('boutique:demarrer', ['sauvegardes' => $this->dossier])->assertSuccessful();

        $copies = glob($this->dossier . '/boutique-*.sqlite');
        $this->assertCount(14, $copies);
        $copie = $this->dossier . '/boutique-' . now()->format('Y-m-d') . '.sqlite';
        $this->assertContains($copie, $copies);
        config(['database.connections.copie' => ['driver' => 'sqlite', 'database' => $copie, 'prefix' => '']]);
        $this->assertSame('m@b.cg', DB::connection('copie')->table('users')->value('email'));

        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    }

    private function baseSqlite(string $nom): Connection
    {
        touch("{$this->dossier}/{$nom}.sqlite");
        config(["database.connections.{$nom}" => [
            'driver' => 'sqlite', 'database' => "{$this->dossier}/{$nom}.sqlite", 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);

        return DB::connection($nom);
    }

    // Une base comme celle de décembre, avant le prix d'achat, l'historique du stock et la caisse
    private function ancienneBoutique(): Connection
    {
        $base   = $this->baseSqlite('ancienne');
        $dates  = ['created_at' => '2026-12-14 10:00:00', 'updated_at' => '2026-12-14 10:00:00'];
        $schema = $base->getSchemaBuilder();
        foreach ([
            'users' => ['name', 'email', 'password', 'role', 'remember_token'],
            'produits' => ['nom', 'categorie', 'prix_vente', 'stock', 'seuil_alerte', 'photo', 'actif'],
            'clients' => ['nom', 'telephone', 'photo'],
            'ventes' => ['user_id', 'client_id', 'date_vente', 'total', 'type_paiement'],
            'ligne_ventes' => ['vente_id', 'produit_id', 'quantite', 'prix_unitaire'],
            'paiements' => ['client_id', 'user_id', 'montant', 'mode_paiement', 'date_paiement'],
        ] as $table => $colonnes) {
            $schema->create($table, function ($t) use ($colonnes) {
                $t->id();
                foreach ($colonnes as $colonne) {
                    $t->string($colonne)->nullable();
                }
                $t->timestamps();
            });
        }
        $base->table('users')->insert($dates + ['id' => 1, 'name' => 'Gérant', 'email' => 'Gerant@boutique.cg', 'password' => bcrypt('ancien-mdp'), 'role' => 'gerant']);
        $base->table('produits')->insert([
            $dates + ['id' => 3, 'nom' => 'Riz', 'categorie' => 'alimentaire', 'prix_vente' => 1000, 'stock' => 12, 'seuil_alerte' => 3, 'photo' => 'test-reprise.jpg', 'actif' => 1],
            $dates + ['id' => 4, 'nom' => 'Produit sans image', 'categorie' => 'autres', 'prix_vente' => 500, 'stock' => 0, 'seuil_alerte' => 3, 'photo' => 'perdue.jpg', 'actif' => 1],
        ]);
        $base->table('clients')->insert($dates + ['id' => 2, 'nom' => 'Mama Odette']);
        $base->table('ventes')->insert([
            $dates + ['id' => 7, 'user_id' => 1, 'client_id' => null, 'date_vente' => '2026-12-14 10:00:00', 'total' => 1000, 'type_paiement' => 'comptant'],
            $dates + ['id' => 8, 'user_id' => 1, 'client_id' => 2, 'date_vente' => '2026-12-14 11:00:00', 'total' => 2000, 'type_paiement' => 'credit'],
        ]);
        $base->table('ligne_ventes')->insert([
            $dates + ['id' => 1, 'vente_id' => 7, 'produit_id' => 3, 'quantite' => 1, 'prix_unitaire' => 1000],
            $dates + ['id' => 2, 'vente_id' => 8, 'produit_id' => 3, 'quantite' => 2, 'prix_unitaire' => 1000],
        ]);
        $base->table('paiements')->insert($dates + ['id' => 1, 'client_id' => 2, 'user_id' => 1, 'montant' => 500, 'mode_paiement' => 'especes', 'date_paiement' => '2026-12-15 09:00:00']);

        return $base;
    }
}
