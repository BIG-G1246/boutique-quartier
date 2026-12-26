<?php

namespace App\Console\Commands;

use App\Models\Produit;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AttacherPhotos extends Command
{
    protected $signature = 'produits:photos {--liste : Affiche les noms de fichiers attendus} {--remplacer : Remplace aussi les photos déjà présentes}';

    protected $description = 'Attache aux produits les photos déposées dans database/photos';

    private const AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function handle(): int
    {
        $dossier = base_path('database/photos');
        File::ensureDirectoryExists($dossier);
        File::ensureDirectoryExists(config('boutique.photos') . '/produits');

        $produits = Produit::where('actif', true)->orderBy('nom')->get();

        if ($this->option('liste')) {
            foreach ($produits as $p) {
                $this->line(sprintf('%-34s %s', Str::slug($p->nom) . '.jpg', $this->trouver($dossier, $p) ? 'OK' : '— manquante'));
            }
            return self::SUCCESS;
        }

        $attachees = 0;
        foreach ($produits as $p) {
            if ($p->photo && ! $this->option('remplacer')) {
                continue;
            }
            $source = $this->trouver($dossier, $p);
            if (! $source) {
                continue;
            }

            // Vérifications : vrai type du fichier et taille maximale de 2 Mo
            $type = (new \finfo(FILEINFO_MIME_TYPE))->file($source);
            if (! isset(self::AUTORISES[$type]) || filesize($source) > 2 * 1024 * 1024) {
                $this->warn('Ignorée (format ou taille) : ' . basename($source));
                continue;
            }

            $nom = Str::random(16) . '.' . self::AUTORISES[$type];
            copy($source, config('boutique.photos') . '/produits/' . $nom);

            if ($p->photo) {
                File::delete(config('boutique.photos') . '/produits/' . basename($p->photo));
            }
            $p->update(['photo' => $nom]);
            $attachees++;
            $this->info($p->nom . ' <- ' . basename($source));
        }

        $this->info("{$attachees} photo(s) attachée(s).");
        return self::SUCCESS;
    }

    private function trouver(string $dossier, Produit $produit): ?string
    {
        $base = Str::slug($produit->nom);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file("{$dossier}/{$base}.{$ext}")) {
                return "{$dossier}/{$base}.{$ext}";
            }
        }
        return null;
    }
}