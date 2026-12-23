<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Gate::define('gerer', fn (User $user) => $user->role === 'gerant');

        // Essais de connexion : 5 par minute depuis un appareil, 30 par heure pour un même compte
        RateLimiter::for('connexion', fn (Request $request) => [
            Limit::perMinute(5)->by('ip|' . $request->ip()),
            Limit::perHour(30)->by('compte|' . strtolower($request->string('email')->toString())),
        ]);

        // En ligne, l'hébergeur indique dans des en-têtes la vraie adresse du visiteur et le https
        if (config('boutique.derriere_proxy')) {
            TrustProxies::at('*');
            TrustProxies::withHeaders(Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO);
        }
    }
}