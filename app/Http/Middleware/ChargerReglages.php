<?php

namespace App\Http\Middleware;

use App\Models\Reglage;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

// Le nom, l'adresse et le téléphone choisis par le gérant remplacent ceux du fichier .env
class ChargerReglages
{
    public function handle(Request $request, Closure $next)
    {
        try {
            Reglage::appliquer();
        } catch (QueryException) {
            // Table pas encore créée (php artisan migrate) : on garde les valeurs de .env
        }

        return $next($request);
    }
}
