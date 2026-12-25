<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

// Boutique installée avec le Setup : tant qu'aucun compte n'existe, tout mène à la page de premier démarrage
class PremierDemarrage
{
    public function handle(Request $request, Closure $next)
    {
        $aFaire = config('boutique.pc') && ! User::exists();

        if ($request->is('demarrage')) {
            // Seulement depuis ce PC : un téléphone du même Wi-Fi ne doit pas pouvoir prendre la place du gérant
            abort_unless($aFaire, 404);
            abort_unless(in_array($request->ip(), ['127.0.0.1', '::1'], true), 403);

            return $next($request);
        }

        return $aFaire && ! $request->is('langue/*') ? redirect()->route('demarrage') : $next($request);
    }
}
