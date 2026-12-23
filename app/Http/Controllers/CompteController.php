<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompteController extends Controller
{
    public function edit(Request $request)
    {
        return view('compte', ['utilisateur' => $request->user()]);
    }

    public function update(Request $request)
    {
        $donnees = $request->validate([
            'actuel'   => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $request->user()->update(['password' => $donnees['password']]);
        $request->user()->tokens()->delete();   // les autres appareils devront se reconnecter

        return redirect()->route('compte')->with('succes', __('Mot de passe changé.'));
    }
}
