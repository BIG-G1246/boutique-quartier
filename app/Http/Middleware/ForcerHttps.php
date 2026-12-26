<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// En ligne, une visite en http est renvoyée en https : les mots de passe ne circulent jamais en clair.
// Sur le PC et le Wi-Fi de la boutique, il n'y a pas de https : rien ne change.
class ForcerHttps
{
    public function handle(Request $request, Closure $next)
    {
        if (! config('boutique.forcer_https')) {
            return $next($request);
        }
        if (! $request->secure()) {
            // 308 garde le formulaire envoyé ; 301 suffit pour une simple page
            return redirect()->secure($request->getRequestUri(), $request->isMethodSafe() ? 301 : 308);
        }

        $reponse = $next($request);
        $reponse->headers->set('Strict-Transport-Security', 'max-age=31536000');   // le navigateur s'en souvient un an

        return $reponse;
    }
}
