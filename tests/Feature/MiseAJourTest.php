<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

// Une boutique déjà installée reçoit une nouvelle version : rien ne doit se perdre, même si la mise à jour échoue
class MiseAJourTest extends TestCase
{
    // Ces fichiers ont déjà modifié des bases installées : les changer ne corrigerait pas ces bases.
    // Pour changer une table, ajoute un NOUVEAU fichier de migration, puis ajoute son empreinte ici une fois publié.
    private const PUBLIEES = [
        '0001_01_01_000000_create_users_table' => '9669220c35b2de9971ae6c4c50b0d02e',
        '0001_01_01_000001_create_cache_table' => 'f3f38b41650112a6282c8dd1f635afb0',
        '0001_01_01_000002_create_jobs_table' => 'ead9cce2650b36345454f85e8c0214a0',
        '2026_12_13_003701_create_produits_table' => '2a39417a87f62fe538e40cac5552b539',
        '2026_12_13_003718_create_clients_table' => '6f4b35cbb8b2248bf3146cd784f1dda3',
        '2026_12_13_003733_create_ventes_table' => '3afc91eaac3774e56ff65c403889499e',
        '2026_12_13_003754_create_ligne_ventes_table' => '10d03b9fb19459c9c0d9bbafc9a950be',
        '2026_12_13_003811_create_paiements_table' => '54ba5f896cc3227e3e0becaa8ff0ce62',
        '2026_12_14_091550_add_photo_to_clients_table' => '9adfb8e91ad99cc4e4bf354c921bc761',
        '2026_12_15_112205_create_fournisseurs_table' => '73bc7bbde9ba320d0299b177f15fa4a0',
        '2026_12_15_112250_add_fournisseur_id_to_produits_table' => 'bc250baae4f4d692bf2ea34efb23c431',
        '2026_12_22_200000_add_prix_achat' => '78f79731dc6fb83c1f4fd4648ea71e76',
        '2026_12_22_200100_create_mouvements_stock_table' => '4b3c812637a006ce9d8bca4f3c2ca2b8',
        '2026_12_22_200200_add_reference_to_ventes_table' => 'ed9d24405367b45f318ee794f3d54110',
        '2026_12_22_200300_create_personal_access_tokens_table' => 'eb77af89d184f92ec893eff344c34999',
        '2026_12_23_100000_add_annulation_et_mode_to_ventes' => '51c9c5212d392310adf6f80d8c1a2044',
        '2026_12_23_100100_create_depenses_et_clotures_tables' => '0e2b02c49e5ffbf8945dcecf68132762',
        '2026_12_23_100200_create_reglages_et_comptes_actifs' => '15d3080a3604bb8876842708d58227db',
    ];

    private string $dossier;
    private string $base;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dossier = sys_get_temp_dir() . '/boutique-maj-' . uniqid();
        $this->base = $this->dossier . '/database.sqlite';
        File::makeDirectory($this->dossier . '/sauvegardes', recursive: true);
        config(['database.default' => 'pc', 'database.connections.pc' => [
            'driver' => 'sqlite', 'database' => $this->base, 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);
    }

    protected function tearDown(): void
    {
        DB::purge('pc');
        config(['database.default' => 'sqlite']);
        File::deleteDirectory($this->dossier);
        File::delete(storage_path('app/reprise.txt'));
        parent::tearDown();
    }

    public function test_les_migrations_publiees_ne_changent_plus(): void
    {
        foreach (self::PUBLIEES as $nom => $empreinte) {
            $contenu = str_replace("\r", '', File::get(database_path("migrations/{$nom}.php")));
            $this->assertSame($empreinte, md5($contenu), "La migration publiée {$nom} a été modifiée.");
        }
    }

    public function test_chaque_ancienne_version_se_met_a_jour_sans_perte(): void
    {
        // Avant le 22/12 (version 1), puis après chaque version suivante
        foreach (['2026_12_16', '2026_12_23_000000', '2026_12_23_100050', '2026_12_24'] as $limite) {
            $this->ancienneBase($limite);
            $this->demarrer()->assertSuccessful();
            DB::purge('pc');

            $this->assertSame('Sucre', DB::table('produits')->value('nom'), $limite);
            $this->assertSame(1500, (int) DB::table('ventes')->value('total'));
            $this->assertSame('especes', DB::table('ventes')->value('mode_paiement'));
            $this->assertSame(1, (int) DB::table('users')->value('actif'));
            $this->assertFileDoesNotExist($this->base . '.nouvelle');
            DB::purge('pc');
        }
    }

    public function test_une_mise_a_jour_ratee_laisse_la_base_intacte(): void
    {
        $this->ancienneBase('2026_12_16');
        $avant = md5_file($this->base);

        // Une migration qui supprime les ventes, puis une autre qui plante
        foreach (["Illuminate\\Support\\Facades\\DB::table('ventes')->delete();", "throw new Exception('panne');"] as $i => $code) {
            $dossier = "{$this->dossier}/mauvaise{$i}";
            File::makeDirectory($dossier);
            File::put("{$dossier}/2099_01_01_00000{$i}_mauvaise.php", "<?php return new class extends Illuminate\\Database\\Migrations\\Migration { public function up(): void { DB::statement('PRAGMA foreign_keys = OFF'); {$code} } };");
        }
        app('migrator')->path($this->dossier . '/mauvaise0');
        $this->demarrer()->assertFailed();
        $this->assertSame($avant, md5_file($this->base));

        app('migrator')->path($this->dossier . '/mauvaise1');
        $this->demarrer()->assertFailed();
        $this->assertSame($avant, md5_file($this->base));
    }

    public function test_une_base_abimee_est_remplacee_par_la_derniere_bonne_sauvegarde(): void
    {
        $this->ancienneBase('2026_12_24');
        $this->demarrer()->assertSuccessful();
        File::put($this->dossier . '/sauvegardes/boutique-2099-01-01.sqlite', 'copie abîmée elle aussi');
        File::put($this->base, str_repeat('abîmé', 2000));

        $this->demarrer()->assertSuccessful();
        DB::purge('pc');
        $this->assertSame('Sucre', DB::table('produits')->value('nom'));
        $this->assertCount(1, glob($this->dossier . '/database-abimee-*.sqlite'));
        $this->assertFileExists(storage_path('app/reprise.txt'));

        // Sans aucune copie utilisable, on ne repart pas d'une base vide : la boutique le dit
        File::cleanDirectory($this->dossier . '/sauvegardes');
        File::put($this->base, str_repeat('abîmé', 2000));
        $this->demarrer()->assertFailed();
        $this->assertStringStartsWith('abîmé', File::get($this->base));
    }

    // Les téléphones ne se mettent pas à jour en même temps que la boutique : on peut ajouter à ces réponses, jamais retirer
    public function test_une_ancienne_application_du_telephone_est_toujours_comprise(): void
    {
        $this->ancienneBase('2026_12_24');
        $this->demarrer()->assertSuccessful();
        DB::table('users')->update(['password' => bcrypt('motdepasse1'), 'actif' => 1]);

        $jeton = $this->postJson('/api/connexion', ['email' => 'm@b.cg', 'password' => 'motdepasse1'])
            ->assertOk()->assertJsonStructure(['jeton', 'utilisateur' => ['id', 'nom', 'gerant']])->json('jeton');
        $this->withToken($jeton);

        // Première application : sans mode de paiement
        $this->postJson('/api/ventes', ['reference' => '3f2b6c1e-8f5a-4a53-9d0a-6a1f5c0b7e11', 'faite_le' => now()->toIso8601String(),
            'type_paiement' => 'comptant', 'client_id' => null, 'lignes' => [['produit_id' => 1, 'quantite' => 1]]])
            ->assertOk()->assertJsonStructure(['id']);

        $this->getJson('/api/boutique')->assertOk()->assertJsonStructure(['nom', 'adresse', 'telephone', 'message', 'clients', 'chiffres',
            'produits' => [['id', 'nom', 'categorie', 'prix', 'stock', 'stock_bas', 'photo']]]);
        $this->getJson('/api/ventes')->assertOk()->assertJsonStructure([['id', 'date', 'total', 'mode', 'annulee', 'credit', 'client', 'vendeur',
            'lignes' => [['nom', 'quantite', 'prix']]]]);
    }

    public function test_les_pages_de_panne_s_affichent_sans_base(): void
    {
        $this->assertStringContainsString('Vos données sont gardées', view('errors.500')->render());
        $this->assertStringContainsString('Mise à jour en cours', view('errors.503')->render());
    }

    private function demarrer()
    {
        return $this->artisan('boutique:demarrer', ['sauvegardes' => $this->dossier . '/sauvegardes']);
    }

    // Une base remplie, comme si la boutique avait été installée avant $limite
    private function ancienneBase(string $limite): void
    {
        DB::purge('pc');
        File::delete($this->base);
        touch($this->base);
        $anciennes = array_filter(glob(database_path('migrations/*.php')), fn ($f) => basename($f) < $limite);
        $this->artisan('migrate', ['--force' => true, '--realpath' => true, '--path' => array_values($anciennes)])->run();

        $m = ['created_at' => now(), 'updated_at' => now()];
        DB::table('users')->insert($m + ['id' => 1, 'name' => 'Money', 'email' => 'm@b.cg', 'password' => 'x', 'role' => 'gerant']);
        DB::table('produits')->insert($m + ['id' => 1, 'nom' => 'Sucre', 'categorie' => 'alimentaire', 'prix_vente' => 500, 'stock' => 7, 'seuil_alerte' => 2]);
        DB::table('ventes')->insert($m + ['id' => 1, 'user_id' => 1, 'date_vente' => now(), 'total' => 1500, 'type_paiement' => 'comptant']
            + ($limite === '2026_12_24' || $limite === '2026_12_23_100050' ? ['mode_paiement' => 'especes'] : []));
        DB::table('ligne_ventes')->insert($m + ['vente_id' => 1, 'produit_id' => 1, 'quantite' => 3, 'prix_unitaire' => 500]);
        DB::purge('pc');
    }
}
