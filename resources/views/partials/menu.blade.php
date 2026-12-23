@php
    $actif = fn (string ...$motifs) => request()->routeIs(...$motifs) ? 'active' : '';
    $liens = array_filter([
        ['dashboard', 'dashboard', 'bi-grid-1x2', 'Tableau de bord', true],
        ['produits.index', 'produits.*', 'bi-box-seam', 'Produits', false],
        ['stock.index', 'stock.*', 'bi-arrow-left-right', 'Mouvements de stock', true],
        ['ventes.index', 'ventes.*', 'bi-receipt', 'Ventes', false],
        ['clients.index', 'clients.*', 'bi-people', 'Clients', false],
        ['caisse.index', 'caisse.*', 'bi-cash-stack', 'Caisse', true],
        ['fournisseurs.index', 'fournisseurs.*', 'bi-truck', 'Fournisseurs', true],
        ['rapports.index', 'rapports.*', 'bi-graph-up', 'Rapports', true],
        ['equipe.index', 'equipe.*', 'bi-person-gear', 'Équipe', true],
        ['reglages', 'reglages', 'bi-shop', 'Ma boutique', true],
    ], fn ($l) => ! $l[4] || auth()->user()->can('gerer'));
@endphp

<div class="menu-contenu">
    <a href="{{ route('accueil') }}" class="marque" title="{{ config('app.name') }}">
        @include('partials.logo', ['taille' => 46])
        <span class="texte">{{ config('app.name') }}</span>
    </a>

    <a class="btn btn-vendre menu-vendre" href="{{ route('ventes.create') }}" title="{{ __('Nouvelle vente') }}">
        <i class="bi bi-cart-plus"></i><span class="texte">{{ __('Nouvelle vente') }}</span>
    </a>

    <nav class="d-flex flex-column gap-1">
        @foreach ($liens as [$route, $motif, $icone, $libelle])
            <a class="menu-lien {{ $actif($motif) }}" href="{{ route($route) }}" title="{{ __($libelle) }}">
                <i class="bi {{ $icone }}"></i><span class="texte">{{ __($libelle) }}</span>
            </a>
        @endforeach
        <button type="button" class="menu-lien border-0 bg-transparent d-none installer">
            <i class="bi bi-download"></i><span class="texte">{{ __("Installer l'application") }}</span>
        </button>
    </nav>

    <div class="mt-auto pt-4">
        <div class="langues-bloc mb-3">@include('partials.langue')</div>
        <div class="utilisateur">
            <a class="mon-compte" href="{{ route('compte') }}" title="{{ __('Mon compte') }}">
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="texte lh-sm">
                    <span class="d-block fw-semibold text-white">{{ auth()->user()->name }}</span>
                    <small>{{ __('Mon compte') }}</small>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="deconnexion">
                @csrf
                <button class="bouton-discret" title="{{ __('Déconnexion') }}" aria-label="{{ __('Déconnexion') }}"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </div>
</div>
