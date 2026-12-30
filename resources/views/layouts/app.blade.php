<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('titre') · {{ config('app.name') }}</title>
    <meta name="robots" content="noindex">
    @include('partials.assets')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar d-none d-lg-block">
        <button type="button" class="replier" id="replier" title="{{ __('Replier ou dérouler le menu') }}" aria-label="{{ __('Replier ou dérouler le menu') }}">
            <i class="bi bi-chevron-left"></i>
        </button>
        @include('partials.menu')
    </aside>

    <div class="app-main">
        <header class="barre-mobile d-lg-none">
            @include('partials.logo', ['taille' => 36]) {{ config('app.name') }}
            @include('partials.cloche')
        </header>
        <div class="barre-haut d-none d-lg-flex no-print">@include('partials.cloche')</div>

        <main class="contenu">
            <div class="etat-reseau reseau" role="status"><i class="bi bi-wifi-off"></i><span>{{ __('Hors ligne. Vous pouvez continuer à vendre : les chiffres affichés datent de votre dernière visite.') }}</span></div>
            <div class="etat-reseau attente no-print"><i class="bi bi-hourglass-split"></i><span class="flex-grow-1"><strong class="nb-attente"></strong> {{ __("vente(s) en attente d'envoi.") }}</span>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('ventes.attente') }}">{{ __('Voir') }}</a></div>
            @include('partials.flash')
            @yield('contenu')
        </main>

        <footer class="pied-app">© {{ date('Y') }} {{ config('app.name') }}</footer>
    </div>
</div>

@php($actif = fn (string $motif) => request()->routeIs($motif) ? 'active' : '')
<nav class="barre-bas d-lg-none" aria-label="{{ __('Menu') }}">
    @can('gerer')
        <a class="{{ $actif('dashboard') }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i>{{ __('Bord') }}</a>
    @else
        <a class="{{ $actif('clients.*') }}" href="{{ route('clients.index') }}"><i class="bi bi-people"></i>{{ __('Clients') }}</a>
    @endcan
    <a class="{{ $actif('produits.*') }}" href="{{ route('produits.index') }}"><i class="bi bi-box-seam"></i>{{ __('Produits') }}</a>
    <a class="vendre" href="{{ route('ventes.create') }}"><i class="bi bi-cart-plus"></i>{{ __('Vendre') }}</a>
    <a class="{{ request()->routeIs('ventes.index', 'ventes.show') ? 'active' : '' }}" href="{{ route('ventes.index') }}"><i class="bi bi-receipt"></i>{{ __('Ventes') }}</a>
    <button type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile"><i class="bi bi-list"></i>{{ __('Menu') }}</button>
</nav>

<div class="offcanvas offcanvas-end offcanvas-menu d-lg-none" tabindex="-1" id="menuMobile" aria-label="{{ __('Menu') }}">
    <div class="offcanvas-body">@include('partials.menu')</div>
</div>

@include('partials.scripts')
</body>
</html>
