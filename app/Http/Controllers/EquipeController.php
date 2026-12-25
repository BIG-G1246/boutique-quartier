<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EquipeController extends Controller
{
    public function index()
    {
        return view('equipe.index', ['membres' => User::orderByDesc('actif')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('equipe.formulaire', ['membre' => new User(['role' => 'vendeur'])]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        User::create($request->validate($this->regles() + ['password' => ['required', 'string', 'min:8', 'max:72']]));

        return redirect()->route('equipe.index')->with('succes', __('Compte créé. Donnez son e-mail et son mot de passe à cette personne.'));
    }

    public function edit(User $membre)
    {
        return view('equipe.formulaire', ['membre' => $membre]);
    }

    public function update(Request $request, User $membre)
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $donnees = $request->validate($this->regles($membre) + ['password' => ['nullable', 'string', 'min:8', 'max:72']]);
        $donnees['actif'] = $request->boolean('actif');

        // Le gérant ne peut pas se retirer ses propres droits : la boutique resterait sans gérant
        if ($membre->is($request->user())) {
            $donnees['actif'] = true;
            $donnees['role']  = $membre->role;
        }
        if (empty($donnees['password'])) {
            unset($donnees['password']);
        }

        $membre->update($donnees);

        if (! $membre->actif || isset($donnees['password'])) {
            $membre->tokens()->delete();   // les téléphones connectés à ce compte perdent l'accès
        }

        return redirect()->route('equipe.index')->with('succes', __('Compte modifié.'));
    }

    private function regles(?User $membre = null): array
    {
        return [
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($membre)],
            'role'  => ['required', Rule::in(['gerant', 'vendeur'])],
        ];
    }
}
