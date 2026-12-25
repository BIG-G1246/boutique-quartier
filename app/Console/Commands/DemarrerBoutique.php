<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

// Lancée par le programme Windows avant chaque ouverture de la boutique
class DemarrerBoutique extends Command
{
    protected $signature = 'boutique:demarrer {sauvegardes : Dossier où garder les copies de la base}';

    protected $description = 'Sauvegarde la base SQLite (une copie par jour), puis la met à jour';

    private const GARDER = 14;

    public function handle(): int
    {
        $base = config('database.connections.sqlite.database');
        if (! is_file($base)) {
            File::ensureDirectoryExists(dirname($base));
            touch($base);
        }

        if (Schema::hasTable('users')) {
            $this->sauvegarder($this->argument('sauvegardes'));
        }

        // Les pages gardées en mémoire peuvent venir de la version précédente
        $this->callSilently('view:clear');

        return $this->call('migrate', ['--force' => true]);
    }

    private function sauvegarder(string $dossier): void
    {
        File::ensureDirectoryExists($dossier);

        $migrateur = app('migrator');
        $aJour = ! array_diff(
            array_keys($migrateur->getMigrationFiles(database_path('migrations'))),
            $migrateur->getRepository()->getRan()
        );

        // Une copie par jour, et toujours une juste avant de modifier la base
        $fichier = $dossier . '/boutique-' . now()->format($aJour ? 'Y-m-d' : 'Y-m-d-His') . '.sqlite';
        if (! is_file($fichier)) {
            DB::statement('VACUUM INTO ?', [$fichier]);
        }

        $copies = glob($dossier . '/boutique-*.sqlite') ?: [];
        sort($copies);
        File::delete(array_slice($copies, 0, -self::GARDER));
    }
}
