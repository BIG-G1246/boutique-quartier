<?php

namespace App\Http\Controllers;

use App\Models\Reglage;
use App\Models\User;
use App\Services\ImportXampp;
use Database\Seeders\ExempleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

        $photos = ImportXampp::dossierPhotos($donnees['ancien_dossier'] ?? null);
        if (! empty($donnees['ancien_dossier']) && ! $photos) {
            return back()->withInput($request->except('mdp_mysql'))
                ->withErrors(['ancien_dossier' => __("Ce dossier ne contient pas les photos de la boutique.")]);
        }

        set_time_limit(300);
        try {
            $copies = app(ImportXampp::class)->importer(
                ImportXampp::connexion($donnees['base'], $donnees['mdp_mysql'] ?? ''), $photos
            );
        } catch (PDOException $e) {
            report($e);
            $message = match (true) {
                Str::contains($e->getMessage(), ['[2002]', '[2006]']) => "MySQL ne répond pas. Ouvrez XAMPP, cliquez sur « Start » à côté de MySQL, puis réessayez.",
                Str::contains($e->getMessage(), '[1049]') => "Aucune base ne porte ce nom dans MySQL.",
                Str::contains($e->getMessage(), ['[1045]', '[1698]']) => "MySQL demande un mot de passe. Écrivez-le ci-dessous.",
                default => "La copie n'a pas marché. Rien n'a été enregistré et l'ancienne boutique n'a pas changé.",
            };

            return back()->withInput($request->except('mdp_mysql'))->withErrors(['base' => __($message)]);
        } catch (RuntimeException $e) {
            return back()->withInput($request->except('mdp_mysql'))->withErrors(['base' => $e->getMessage()]);
        }

        return redirect()->route('login')->with('succes', __(
            'Votre boutique est reprise : :produits produits, :clients clients et :ventes ventes. Connectez-vous avec votre e-mail et votre mot de passe habituels.',
            ['produits' => $copies['produits'], 'clients' => $copies['clients'], 'ventes' => $copies['ventes']]
        ));
    }
}
