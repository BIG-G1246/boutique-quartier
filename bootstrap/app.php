<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\ForcerHttps::class);
        $middleware->append(\App\Http\Middleware\ChargerReglages::class);
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class, \App\Http\Middleware\PremierDemarrage::class]);
        // Une personne déjà connectée qui ouvre la page de connexion va sur sa page de départ
        $middleware->redirectUsersTo(fn () => route(auth()->user()->pageDepart()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
