<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        if (Auth::attempt($donnees + ['actif' => true])) {
            $request->session()->regenerate();
            return redirect()->intended(
                auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index')
            );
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