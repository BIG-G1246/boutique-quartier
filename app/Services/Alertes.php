<?php

namespace App\Services;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

// Ce que montre la cloche : les produits à refaire et, sur le PC du Setup, la nouvelle version
class Alertes
{
    public static function pour(User $user): array
    {
        $gerant = $user->can('gerer');

        return Produit::where('actif', true)->whereColumn('stock', '<=', 'seuil_alerte')
            ->orderBy('stock')->orderBy('nom')->get()
            ->map(fn ($p) => [
                'id'      => $p->id,
                'nom'     => $p->nom,
                'stock'   => $p->stock,
                'etat'    => $p->etatStock(),
                'detail'  => $p->stock > 0 ? __('Reste :n', ['n' => $p->stock]) : __('Épuisé'),
                'adresse' => $gerant ? route('stock.show', $p) : route('produits.index'),
            ])->all();
    }

    // Une page ouverte interroge cette adresse chaque minute. Elle est signée et sans session :
    // la surveillance ne prolonge donc pas la connexion d'une personne partie sans se déconnecter.
    public static function adresse(User $user): string
    {
        return url(URL::temporarySignedRoute('api.alertes.page', now()->addMinutes((int) config('session.lifetime')),
            ['user' => $user->id, 'langue' => app()->getLocale()], absolute: false));
    }

    // Boutique.exe écrit ce fichier quand une version plus récente est publiée
    public static function nouvelleVersion(): ?string
    {
        $fichier = config('boutique.nouvelle_version');
        $version = $fichier && is_file($fichier) ? trim((string) @file_get_contents($fichier)) : '';

        return preg_match('/^\d+(\.\d+){1,3}$/', $version) ? $version : null;
    }

    // Vrai devant le PC où le Setup est installé : là, c'est Boutique.exe qui montre les notifications Windows
    public static function surPc(Request $request): bool
    {
        return config('boutique.pc') && in_array($request->ip(), ['127.0.0.1', '::1'], true);
    }
}
