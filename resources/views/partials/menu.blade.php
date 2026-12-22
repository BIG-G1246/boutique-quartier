@php($actif = fn (string ...$motifs) => request()->routeIs(...$motifs) ? 'active' : '')

<div class="menu-contenu">
    <a href="{{ route('accueil') }}" class="marque">
        @include('partials.logo', ['taille' => 42])
        <span>{{ config('app.name') }}</span>
    </a>

    <a class="btn btn-primary w-100 mb-3" href="{{ route('ventes.create') }}">
        <i class="bi bi-cart-plus me-2"></i>{{ __('Nouvelle vente') }}
    </a>

    <nav class="d-flex flex-column gap-1">
        @can('gerer')
            <a class="menu-lien {{ $actif('dashboard') }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>{{ __('Tableau de bord') }}</a>
        @endcan
        <a class="menu-lien {{ $actif('produits.*') }}" href="{{ route('produits.index') }}"><i class="bi bi-box-seam"></i>{{ __('Produits') }}</a>
        @can('gerer')
            <a class="menu-lien {{ $actif('stock.*') }}" href="{{ route('stock.index') }}"><i class="bi bi-arrow-left-right"></i>{{ __('Mouvements de stock') }}</a>
        @endcan
        <a class="menu-lien {{ $actif('ventes.*') }}" href="{{ route('ventes.index') }}"><i class="bi bi-cart-check"></i>{{ __('Ventes') }}</a>
        <a class="menu-lien {{ $actif('clients.*') }}" href="{{ route('clients.index') }}"><i class="bi bi-people"></i>{{ __('Clients') }}</a>
        @can('gerer')
            <a class="menu-lien {{ $actif('fournisseurs.*') }}" href="{{ route('fournisseurs.index') }}"><i class="bi bi-truck"></i>{{ __('Fournisseurs') }}</a>
            <a class="menu-lien {{ $actif('rapports.*') }}" href="{{ route('rapports.index') }}"><i class="bi bi-graph-up-arrow"></i>{{ __('Rapports') }}</a>
        @endcan
    </nav>

    <div class="mt-auto pt-3">
        <div class="mb-3">@include('partials.langue')</div>
        <div class="utilisateur">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-circle fs-4"></i>
                <div class="lh-sm">
                    <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
                    <small>{{ auth()->user()->role === 'gerant' ? __('Gérant') : __('Vendeur') }}</small>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>{{ __('Déconnexion') }}</button>
            </form>
        </div>
    </div>
</div>