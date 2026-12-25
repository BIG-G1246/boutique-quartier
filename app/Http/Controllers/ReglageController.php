<?php

namespace App\Http\Controllers;

use App\Models\Reglage;
use App\Services\ImportXampp;
use App\Services\RetrouverPhotos;
use Illuminate\Http\Request;
use PDOException;

class ReglageController extends Controller
{
    public function edit()
    {
        return view('reglages', ['valeurs' => array_map(fn ($c) => config($c), Reglage::CONFIG)]);
    }

    // Boutique installée avec le Setup : reprend les photos restées dans l'ancien projet
    public function photos(Request $request, RetrouverPhotos $recherche)
    {
        // Lit les dossiers du PC : jamais depuis un autre appareil
        abort_unless(config('boutique.pc') && in_array($request->ip(), ['127.0.0.1', '::1'], true), 403);

        $donnees = $request->validate([
            'dossier'   => ['nullable', 'string', 'max:255'],
            'base'      => ['required', 'string', 'max:64', 'regex:/^[\w-]+$/'],
            'mdp_mysql' => ['nullable', 'string', 'max:100'],
        ]);
        $dossier = RetrouverPhotos::nettoyer($donnees['dossier'] ?? null);
        if ($dossier && ! is_dir($dossier)) {
            return back()->withInput($request->only('dossier', 'base'))->withErrors(['dossier' => __("Ce dossier n'existe pas. Vérifiez l'adresse.")]);
        }

        set_time_limit(300);
        $ancienne = ImportXampp::connexion($donnees['base'], $donnees['mdp_mysql'] ?? '');
        try {
            $ancienne->table('produits')->exists();
        } catch (PDOException $e) {
            report($e);
            return back()->withInput($request->only('dossier', 'base'))->withErrors(['base' => ImportXampp::expliquer($e)]);
        }

        $resultat = $recherche->chercher($ancienne, array_filter([$dossier, ...RetrouverPhotos::dossiersHabituels()]));

        if (! $resultat['retrouvees'] && ! $resultat['manquantes']) {
            return redirect()->route('reglages')->with('succes', __('Tous les produits ont déjà leur photo.'));
        }

        return redirect()->route('reglages')->with($resultat['retrouvees'] ? 'succes' : 'erreur', __(
            ':n photos retrouvées. Produits encore sans photo : :m.', ['n' => $resultat['retrouvees'], 'm' => $resultat['manquantes']]
        ));
    }

    public function update(Request $request)
    {
        $donnees = $request->validate([
            'nom'       => ['required', 'string', 'max:60'],
            'adresse'   => ['nullable', 'string', 'max:120'],
            'telephone' => ['nullable', 'regex:/^[0-9+ ]{6,20}$/'],
            'horaires'  => ['nullable', 'string', 'max:120'],
            'message'   => ['nullable', 'string', 'max:120'],
        ]);

        foreach (array_keys(Reglage::CONFIG) as $cle) {
            Reglage::updateOrCreate(['cle' => $cle], ['valeur' => $donnees[$cle] ?? null]);
        }

        return redirect()->route('reglages')->with('succes', __('Informations enregistrées.'));
    }
}
