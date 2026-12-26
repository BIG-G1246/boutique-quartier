<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') · {{ config('app.name') }}</title>
    @include('partials.referencement')
    @include('partials.assets')
</head>
<body class="d-flex flex-column min-vh-100">
@php
    $entree = auth()->check() ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index')) : route('login');
    $sections = ['fonctions' => 'Fonctions', 'apercu' => 'Aperçu', 'fonctionnement' => 'Comment ça marche', 'telephone' => 'Sur téléphone', 'questions' => 'Questions'];
@endphp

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
                @foreach ($sections as $ancre => $titre)
                    <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}#{{ $ancre }}">{{ __($titre) }}</a></li>
                @endforeach
            </ul>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                @include('partials.langue')
                @auth
                    <a class="btn btn-vendre btn-sm px-3" href="{{ $entree }}">{{ __("Ouvrir l'application") }}</a>
                @else
                    <a class="btn btn-vendre btn-sm px-3" href="{{ route('login') }}">{{ __('Connexion') }}</a>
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
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 fw-bold text-white mb-3">@include('partials.logo', ['taille' => 40]) {{ config('app.name') }}</div>
                <p class="mb-0" style="max-width: 36ch">{{ __('Stock, ventes et crédits des boutiques de quartier, en français et en lingala.') }}</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="titre-pied">{{ __('Découvrir') }}</h2>
                @foreach ($sections as $ancre => $titre) <a href="{{ route('accueil') }}#{{ $ancre }}">{{ __($titre) }}</a> @endforeach
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="titre-pied">{{ __('Utiliser') }}</h2>
                <a href="{{ $entree }}">{{ auth()->check() ? __("Ouvrir l'application") : __('Se connecter') }}</a>
                <a href="{{ config('boutique.apk') }}" rel="noopener">{{ __('Télécharger pour Android') }}</a>
                <a href="{{ config('boutique.setup') }}" rel="noopener">{{ __('Télécharger pour Windows') }}</a>
                @if (config('boutique.telephone')) <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('boutique.telephone')) }}">{{ config('boutique.telephone') }}</a> @endif
            </div>
        </div>
        <div class="liens-legaux">
            <a href="{{ route('confidentialite') }}">{{ __('Confidentialité') }}</a>
            <a href="{{ route('conditions') }}">{{ __('Conditions générales') }}</a>
        </div>
        <div class="bas-de-page">{{ __('Projet de soutenance, IBanT.') }} {{ __('Fait au Congo-Brazzaville') }}, {{ date('Y') }}.</div>
    </div>
</footer>

@include('partials.cookies')
@include('partials.scripts')
</body>
</html>