<?php

namespace App\Http\Controllers;

use App\Models\Reglage;
use App\Models\User;
use App\Services\ImportXampp;
use App\Services\RetrouverPhotos;
use Database\Seeders\ExempleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PDOException;
use RuntimeException;

// Première ouverture de la boutique installée avec le Setup Windows (voir PremierDemarrage)
class DemarrageController extends Controller
{
    public function formulaire()
    {
        return view('demarrage');
    }

    public function enregistrer(Request $request)
    {
        $request->validate(['depart' => ['required', Rule::in(['vide', 'exemple', 'xampp'])]]);

        return $request->input('depart') === 'xampp' ? $this->reprendre($request) : $this->creer($request);
    }

    private function creer(Request $request)
    {
        $donnees = $request->validate([
            'boutique' => ['required', 'string', 'max:60'],
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $gerant = DB::transaction(function () use ($request, $donnees) {
            Reglage::create(['cle' => 'nom', 'valeur' => $donnees['boutique']]);
            $gerant = User::create([
                'name' => $donnees['name'], 'email' => $donnees['email'], 'password' => $donnees['password'], 'role' => 'gerant',
            ]);
            if ($request->input('depart') === 'exemple') {
                (new ExempleSeeder)->run();
            }

            return $gerant;
        });

        if ($request->input('depart') === 'exemple') {
            Artisan::call('produits:photos');
        }

        Auth::login($gerant);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('succes', __('Votre boutique est prête.'));
    }

    private function reprendre(Request $request)
    {
        $donnees = $request->validate([
            'base'         => ['required', 'string', 'max:64', 'regex:/^[\w-]+$/'],
            'mdp_mysql'    => ['nullable', 'string', 'max:100'],
            'ancien_dossier' => ['nullable', 'string', 'max:255'],
        ]);

        $dossier = RetrouverPhotos::nettoyer($donnees['ancien_dossier'] ?? null);
        if ($dossier && ! is_dir($dossier)) {
            return back()->withInput($request->except('mdp_mysql'))
                ->withErrors(['ancien_dossier' => __("Ce dossier n'existe pas. Vérifiez l'adresse.")]);
        }

        set_time_limit(300);
        try {
            $ancienne = ImportXampp::connexion($donnees['base'], $donnees['mdp_mysql'] ?? '');
            $copies   = app(ImportXampp::class)->importer($ancienne);
        } catch (PDOException $e) {
            report($e);

            return back()->withInput($request->except('mdp_mysql'))->withErrors(['base' => ImportXampp::expliquer($e)]);
        } catch (RuntimeException $e) {
            return back()->withInput($request->except('mdp_mysql'))->withErrors(['base' => $e->getMessage()]);
        }

        $photos = app(RetrouverPhotos::class)->chercher($ancienne, array_filter([$dossier, ...RetrouverPhotos::dossiersHabituels()]));
        if ($photos['manquantes']) {
            session()->flash('erreur', __(
                ":n produits n'ont pas de photo. Le gérant peut les chercher dans « Ma boutique ».", ['n' => $photos['manquantes']]
            ));
        }

        return redirect()->route('login')->with('succes', __(
            'Votre boutique est reprise : :produits produits, :clients clients et :ventes ventes. Connectez-vous avec votre e-mail et votre mot de passe habituels.',
            ['produits' => $copies['produits'], 'clients' => $copies['clients'], 'ventes' => $copies['ventes']]
        ));
    }
}
