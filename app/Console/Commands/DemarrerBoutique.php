<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use RuntimeException;
use Throwable;

// Lancée par le programme Windows avant chaque ouverture de la boutique.
// Règle : la base du commerçant n'est jamais modifiée directement. Une mise à jour se fait sur une copie,
// qui prend sa place seulement si tout a réussi. Une panne ou une coupure de courant ne casse donc rien.
class DemarrerBoutique extends Command
{
    protected $signature = 'boutique:demarrer {sauvegardes : Dossier où garder les copies de la base}';

    protected $description = 'Vérifie et sauvegarde la base SQLite (une copie par jour), puis la met à jour';

    private const GARDER = 14;

    // Ce qui ne doit jamais diminuer pendant une mise à jour
    private const PRECIEUX = ['users', 'produits', 'clients', 'ventes', 'ligne_ventes', 'paiements', 'fournisseurs', 'depenses', 'clotures', 'mouvements_stock'];

    public function handle(): int
    {
        $connexion = config('database.default');
        $base = config("database.connections.{$connexion}.database");
        $sauvegardes = $this->argument('sauvegardes');
        File::ensureDirectoryExists(dirname($base));
        File::ensureDirectoryExists($sauvegardes);

        // Les pages gardées en mémoire peuvent venir de la version précédente
        $this->callSilently('view:clear');

        try {
            DB::purge($connexion);
            if (is_file($base) && ! $this->saine($base)) {
                $this->reprendreSauvegarde($base, $sauvegardes);
            }

            $avant = is_file($base) ? $this->compter($base) : [];
            $aJour = isset($avant['users']) && ! $this->migrationsEnAttente($base);
            if (isset($avant['users'])) {
                $this->sauvegarder($base, $sauvegardes, $aJour);
            }
            if (! $aJour) {
                $this->mettreAJour($connexion, $base, $avant);
            }
        } catch (Throwable $e) {
            report($e);
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function mettreAJour(string $connexion, string $base, array $avant): void
    {
        $copie = $base . '.nouvelle';
        File::delete([$copie, $copie . '-journal']);
        if ($avant) {
            $this->copier($base, $copie);
        } else {
            touch($copie);
        }

        config(["database.connections.{$connexion}.database" => $copie]);
        DB::purge($connexion);
        try {
            if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
                throw new RuntimeException('La mise à jour de la base a échoué.');
            }
        } finally {
            DB::purge($connexion);
            config(["database.connections.{$connexion}.database" => $base]);
        }

        $apres = $this->saine($copie) ? $this->compter($copie) : [];
        foreach ($avant as $table => $nombre) {
            if (($apres[$table] ?? 0) < $nombre) {
                throw new RuntimeException("La mise à jour aurait perdu des lignes de « {$table} » : elle est refusée.");
            }
        }

        if (! rename($copie, $base)) {
            throw new RuntimeException('La base mise à jour n\'a pas pu prendre la place de l\'ancienne.');
        }
    }

    private function sauvegarder(string $base, string $dossier, bool $aJour): void
    {
        // Une copie par jour, et toujours une juste avant une mise à jour
        $fichier = $dossier . '/boutique-' . now()->format($aJour ? 'Y-m-d' : 'Y-m-d-His') . '.sqlite';
        if (! is_file($fichier)) {
            // Un autre nom pendant l'écriture : une copie coupée en plein milieu ne passe pas pour une bonne
            File::delete($fichier . '.partiel');
            $this->copier($base, $fichier . '.partiel');
            rename($fichier . '.partiel', $fichier);
        }

        $copies = glob($dossier . '/boutique-*.sqlite') ?: [];
        sort($copies);
        File::delete(array_slice($copies, 0, -self::GARDER));
    }

    // Base abîmée (coupure de courant, disque) : on reprend la dernière bonne copie, et on garde le fichier abîmé
    private function reprendreSauvegarde(string $base, string $dossier): void
    {
        $copies = glob($dossier . '/boutique-*.sqlite') ?: [];
        rsort($copies);
        foreach ($copies as $copie) {
            if (! $this->saine($copie)) {
                continue;
            }
            File::copy($copie, $base . '.reprise');
            rename($base, dirname($base) . '/database-abimee-' . now()->format('Y-m-d-His') . '.sqlite');
            rename($base . '.reprise', $base);
            // Montré au gérant sur le tableau de bord
            File::put(storage_path('app/reprise.txt'), date('d/m/Y', filemtime($copie)));

            return;
        }

        if (filesize($base) > 0) {
            throw new RuntimeException('Le fichier des données est abîmé et aucune sauvegarde n\'est utilisable. Ne supprimez rien.');
        }
    }

    private function ouvrir(string $fichier): PDO
    {
        return new PDO('sqlite:' . $fichier, options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    }

    private function saine(string $fichier): bool
    {
        if (filesize($fichier) === 0) {
            return false;
        }
        try {
            return $this->ouvrir($fichier)->query('PRAGMA quick_check')->fetchColumn() === 'ok';
        } catch (\PDOException $e) {
            // Base occupée par un autre programme : ce n'est pas une base abîmée
            if (in_array($e->errorInfo[1] ?? null, [5, 6], true)) {
                throw new RuntimeException('Les données sont utilisées par un autre programme. Fermez-le, puis rouvrez la boutique.', previous: $e);
            }

            return false;
        }
    }

    private function copier(string $base, string $vers): void
    {
        $this->ouvrir($base)->prepare('VACUUM INTO ?')->execute([$vers]);
    }

    /** @return array<string, int> */
    private function compter(string $fichier): array
    {
        $pdo = $this->ouvrir($fichier);
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
        $nombres = [];
        foreach (array_intersect(self::PRECIEUX, $tables) as $table) {
            $nombres[$table] = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        }

        return $nombres;
    }

    private function migrationsEnAttente(string $base): bool
    {
        $faites = $this->ouvrir($base)->query('SELECT migration FROM migrations')->fetchAll(PDO::FETCH_COLUMN);

        return (bool) array_diff(array_keys(app('migrator')->getMigrationFiles(database_path('migrations'))), $faites);
    }
}
