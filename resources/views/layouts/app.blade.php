<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') · {{ config('app.name') }}</title>
    @include('partials.assets')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar d-none d-lg-flex">
        @include('partials.menu')
    </aside>

    <div class="app-main">
        <header class="barre-mobile d-lg-none d-flex align-items-center justify-content-between px-3 py-2">
            <button class="btn btn-outline-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="{{ __('Menu') }}">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="text-white fw-semibold d-flex align-items-center gap-2">
                @include('partials.logo', ['taille' => 30]) {{ config('app.name') }}
            </span>
            <span style="width:38px"></span>
        </header>

        <main class="contenu">
            @include('partials.flash')
            @yield('contenu')
        </main>

        <footer class="pied-app">
            © {{ date('Y') }} {{ config('app.name') }} · {{ __('Gestion des stocks et des crédits') }}
        </footer>
    </div>
</div>

<div class="offcanvas offcanvas-start offcanvas-menu d-lg-none" tabindex="-1" id="menuMobile">
    <div class="offcanvas-header justify-content-end pb-0">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div class="offcanvas-body">
        @include('partials.menu')
    </div>
</div>

@include('partials.scripts')
</body>
</html>