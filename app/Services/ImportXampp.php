<?php

namespace App\Services;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDOException;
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

    // Message à montrer quand MySQL refuse
    public static function expliquer(PDOException $e): string
    {
        return __(match (true) {
            Str::contains($e->getMessage(), ['[2002]', '[2006]']) => "MySQL ne répond pas. Ouvrez XAMPP, cliquez sur « Start » à côté de MySQL, puis réessayez.",
            Str::contains($e->getMessage(), '[1049]') => "Aucune base ne porte ce nom dans MySQL.",
            Str::contains($e->getMessage(), ['[1045]', '[1698]']) => "MySQL demande un mot de passe. Écrivez-le ci-dessous.",
            default => "La copie n'a pas marché. Rien n'a été enregistré et l'ancienne boutique n'a pas changé.",
        });
    }

    /** @return array<string, int> nombre de lignes copiées par table */
    public function importer(Connection $source): array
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

        return DB::transaction(function () use ($source, $schema) {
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
}
