<?php

namespace App\Services;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

// Copie une boutique qui tournait avec XAMPP (MySQL) dans la base de ce PC.
// L'ancienne base est seulement lue, jamais modifiée. Les anciennes versions du projet sont acceptées.
class ImportXampp
{
    // Dans l'ordre des liens : une table vient après celles dont elle dépend
    private const TABLES = [
        'fournisseurs', 'users', 'produits', 'clients', 'ventes', 'ligne_ventes', 'paiements',
        'mouvements_stock', 'depenses', 'clotures', 'reglages',
    ];

    private const OBLIGATOIRES = ['users', 'produits', 'clients', 'ventes', 'ligne_ventes', 'paiements'];

    public static function connexion(string $base, string $motDePasse): Connection
    {
        config(['database.connections.xampp' => [
            'database' => $base, 'username' => 'root', 'password' => $motDePasse,
            'host' => '127.0.0.1', 'port' => '3306', 'unix_socket' => '', 'url' => null,
            'options' => [\PDO::ATTR_TIMEOUT => 5],
        ] + config('database.connections.mysql')]);
        DB::purge('xampp');

        return DB::connection('xampp');
    }

    /** @return array<string, int> nombre de lignes copiées par table */
    public function importer(Connection $source, ?string $dossierPhotos = null): array
    {
        $schema = $source->getSchemaBuilder();
        foreach (self::OBLIGATOIRES as $table) {
            if (! $schema->hasTable($table)) {
                throw new RuntimeException(__("Cette base n'est pas celle de la Boutique de quartier."));
            }
        }
        if (! $source->table('users')->where('role', 'gerant')->exists()) {
            throw new RuntimeException(__("Cette base n'a pas de compte gérant."));
        }

        $copies = DB::transaction(function () use ($source, $schema) {
            $copies = [];
            foreach (self::TABLES as $table) {
                $copies[$table] = $schema->hasTable($table) ? $this->copier($source, $table) : 0;
            }

            // Une version plus ancienne ne notait pas encore ces informations
            DB::table('ventes')->where('type_paiement', 'comptant')->whereNull('mode_paiement')->update(['mode_paiement' => 'especes']);
            if (! $schema->hasTable('mouvements_stock')) {
                $this->creerHistorique();
            }

            return $copies;
        });

        $this->reprendrePhotos($dossierPhotos);

        return $copies;
    }

    private function copier(Connection $source, string $table): int
    {
        $colonnes = array_values(array_intersect(
            Schema::getColumnListing($table),
            $source->getSchemaBuilder()->getColumnListing($table)
        ));
        $cle = $table === 'reglages' ? 'cle' : 'id';
        $nombre = 0;

        $source->table($table)->select($colonnes)->orderBy($cle)->chunk(200, function ($lignes) use ($table, &$nombre) {
            $lignes = $lignes->map(function ($ligne) use ($table) {
                $ligne = (array) $ligne;
                if ($table === 'users') {
                    $ligne['email'] = Str::lower($ligne['email']);
                    $ligne['remember_token'] = null;
                }

                return $ligne;
            });
            DB::table($table)->insert($lignes->all());
            $nombre += $lignes->count();
        });

        return $nombre;
    }

    private function creerHistorique(): void
    {
        DB::table('produits')->where('stock', '>', 0)->orderBy('id')->each(fn ($produit) => DB::table('mouvements_stock')->insert([
            'produit_id' => $produit->id, 'type' => 'initial', 'quantite' => $produit->stock,
            'stock_apres' => $produit->stock, 'created_at' => now(), 'updated_at' => now(),
        ]));
    }

    private function reprendrePhotos(?string $dossier): void
    {
        foreach (['produits', 'clients'] as $table) {
            File::ensureDirectoryExists(public_path("photos/{$table}"));

            foreach (DB::table($table)->whereNotNull('photo')->get(['id', 'photo']) as $ligne) {
                $nom   = basename($ligne->photo);
                $copie = public_path("photos/{$table}/{$nom}");
                $trouvee = is_file($copie)
                    || ($dossier && is_file("{$dossier}/{$table}/{$nom}") && copy("{$dossier}/{$table}/{$nom}", $copie));
                if (! $trouvee) {
                    DB::table($table)->where('id', $ligne->id)->update(['photo' => null]);
                }
            }
        }

        Artisan::call('produits:photos');   // les produits connus sans photo reçoivent celle du projet
    }

    // Dossier « photos » de l'ancien projet : celui indiqué, sinon le premier trouvé dans XAMPP
    public static function dossierPhotos(?string $projet): ?string
    {
        $projets = $projet ? [$projet] : (glob('C:/xampp/htdocs/*', GLOB_ONLYDIR) ?: []);
        foreach ($projets as $chemin) {
            $photos = rtrim(str_replace('\\', '/', $chemin), '/') . '/public/photos';
            if (is_dir("{$photos}/produits")) {
                return $photos;
            }
        }

        return null;
    }
}
