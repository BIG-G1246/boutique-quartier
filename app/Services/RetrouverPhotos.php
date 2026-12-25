<?php

namespace App\Services;

use FilesystemIterator;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

// Remet les photos des produits et des clients d'une ancienne installation.
// Chaque photo porte un nom unique, enregistré dans la base : on cherche ce nom dans les dossiers donnés.
class RetrouverPhotos
{
    private const IGNORES = ['vendor', 'node_modules', '.git', 'AppData', 'Windows', 'Program Files', 'Program Files (x86)'];

    private const PROFONDEUR = 9;

    private const LIMITE = 300000;   // fichiers regardés au plus, pour ne pas chercher sans fin

    /**
     * @param  Connection|null  $ancienne  ancienne base, pour les noms qui manquent dans la nouvelle
     * @param  string[]  $dossiers
     * @return array{retrouvees: int, manquantes: int}
     */
    public function chercher(?Connection $ancienne, array $dossiers): array
    {
        $voulues = [];   // nom du fichier => [table, id]
        foreach (['produits', 'clients'] as $table) {
            File::ensureDirectoryExists(config('boutique.photos') . "/{$table}");
            foreach ($this->sansPhoto($table) as $ligne) {
                $nom = $ligne->photo ?: ($ancienne ? $this->ancienNom($ancienne, $table, $ligne) : null);
                if ($nom) {
                    $voulues[basename($nom)] = [$table, $ligne->id];
                }
            }
        }
        $avant = $this->sansPhoto('produits')->count() + $this->sansPhoto('clients')->count();

        if ($voulues) {
            $this->copier($voulues, $dossiers);
        }

        // Un nom sans fichier donnerait une image cassée
        foreach (['produits', 'clients'] as $table) {
            DB::table($table)->whereIn('id', $this->sansPhoto($table)->pluck('id'))->update(['photo' => null]);
        }
        Artisan::call('produits:photos');   // les produits connus sans photo reçoivent celle du projet

        $manquantes = $this->sansPhoto('produits')->where('actif', 1)->count();

        return [
            'retrouvees' => $avant - $this->sansPhoto('produits')->count() - $this->sansPhoto('clients')->count(),
            'manquantes' => $manquantes,
        ];
    }

    // Lignes sans photo, ou dont le fichier n'est pas là
    private function sansPhoto(string $table)
    {
        return DB::table($table)->get($table === 'produits' ? ['id', 'nom', 'photo', 'actif'] : ['id', 'nom', 'photo'])
            ->filter(fn ($l) => ! $l->photo || ! is_file(config('boutique.photos') . "/{$table}/" . basename($l->photo)));
    }

    private function ancienNom(Connection $ancienne, string $table, object $ligne): ?string
    {
        // Le nom aussi doit correspondre : le même numéro peut désigner autre chose dans l'ancienne base
        return $ancienne->table($table)->where('id', $ligne->id)->where('nom', $ligne->nom)->value('photo');
    }

    private function copier(array $voulues, array $dossiers): void
    {
        $vus = 0;
        foreach ($dossiers as $dossier) {
            if (! is_dir($dossier) || ! is_readable($dossier)) {
                continue;
            }
            $fichiers = new RecursiveIteratorIterator(
                new RecursiveCallbackFilterIterator(
                    new RecursiveDirectoryIterator($dossier, FilesystemIterator::SKIP_DOTS),
                    fn ($f) => ! $f->isLink() && ! in_array($f->getFilename(), self::IGNORES, true)
                ),
                RecursiveIteratorIterator::LEAVES_ONLY,
                RecursiveIteratorIterator::CATCH_GET_CHILD   // un dossier interdit est sauté
            );
            $fichiers->setMaxDepth(self::PROFONDEUR);

            foreach ($fichiers as $fichier) {
                if (! $voulues || ++$vus > self::LIMITE) {
                    return;
                }
                $nom = $fichier->getFilename();
                if (! isset($voulues[$nom]) || ! $fichier->isFile()) {
                    continue;
                }
                [$table, $id] = $voulues[$nom];
                if (@copy($fichier->getPathname(), config('boutique.photos') . "/{$table}/{$nom}")) {
                    DB::table($table)->where('id', $id)->update(['photo' => $nom]);
                    unset($voulues[$nom]);
                }
            }
        }
    }

    // Endroits où se trouve d'habitude un projet, sur le PC de la personne
    public static function dossiersHabituels(): array
    {
        $personne = rtrim(str_replace('\\', '/', (string) getenv('USERPROFILE')), '/');
        $dossiers = ['C:/xampp/htdocs'];
        if ($personne !== '') {
            foreach (['Desktop', 'Documents', 'Downloads', 'OneDrive'] as $nom) {
                $dossiers[] = "{$personne}/{$nom}";
            }
        }

        return $dossiers;
    }

    // « Copier en tant que chemin d'accès » de Windows ajoute des guillemets
    public static function nettoyer(?string $dossier): ?string
    {
        return trim((string) $dossier, " \t\"'") ?: null;
    }
}
