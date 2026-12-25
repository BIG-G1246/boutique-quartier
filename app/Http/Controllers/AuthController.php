<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formulaire()
    {
        return view('auth.connexion');
    }

    public function connecter(Request $request)
    {
        $donnees = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $donnees['email'] = Str::lower($donnees['email']);

        if (Auth::attempt($donnees + ['actif' => true])) {
            $request->session()->regenerate();
            return redirect()->intended(route(auth()->user()->pageDepart()));
        }

        return back()->withErrors(['email' => __('Identifiants incorrects.')])->onlyInput('email');
    }

    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}