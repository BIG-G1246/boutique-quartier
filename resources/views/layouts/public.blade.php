<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') · {{ config('app.name') }}</title>
    @include('partials.assets')
</head>
<body class="d-flex flex-column min-vh-100">
@php($entree = auth()->check() ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index')) : route('login'))

<nav class="navbar navbar-expand-lg navbar-dark nav-public sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('accueil') }}">
            @include('partials.logo', ['taille' => 36]) {{ config('app.name') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPublic" aria-label="{{ __('Menu') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPublic">
            <ul class="navbar-nav ms-lg-4 me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}#fonctions">{{ __('Fonctions') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}#fonctionnement">{{ __('Comment ça marche') }}</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                @include('partials.langue')
                @auth
                    <a class="btn btn-primary btn-sm px-3" href="{{ $entree }}">{{ __("Ouvrir l'application") }}</a>
                @else
                    <a class="btn btn-primary btn-sm px-3" href="{{ route('login') }}">{{ __('Connexion') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @if (session('succes') || session('erreur'))
        <div class="container pt-3">@include('partials.flash')</div>
    @endif
    @yield('contenu')
</main>

<footer class="pied-public">
    <div class="bande-drapeau"></div>
    <div class="container py-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="d-flex align-items-center gap-2">@include('partials.logo', ['taille' => 28]) {{ config('app.name') }}</span>
        <span class="small">{{ __('Fait au Congo-Brazzaville') }} · © {{ date('Y') }}</span>
    </div>
</footer>

@include('partials.scripts')
</body>
</html>