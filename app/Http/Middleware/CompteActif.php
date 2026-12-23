<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Un compte désactivé perd l'accès tout de suite, même s'il est déjà connecté
class CompteActif
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()->actif) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            throw new AuthenticationException(redirectTo: route('login'));
        }

        return $next($request);
    }
}
