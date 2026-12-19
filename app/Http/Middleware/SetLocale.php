<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $langue = $request->session()->get('locale', 'fr');
        app()->setLocale(in_array($langue, ['fr', 'ln'], true) ? $langue : 'fr');

        return $next($request);
    }
}