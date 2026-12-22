@extends('layouts.public')

@section('titre', __('Accueil'))

@section('contenu')
@php
    $entree = auth()->check()
        ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index'))
        : route('login');
    $libelleEntree = auth()->check() ? __("Ouvrir l'application") : __('Se connecter');
@endphp

{{-- Haut de page : le ticket sort de l'imprimante --}}
<section class="vitrine">
    {{-- x, y : place ; t : taille ; dx, dy : mouvement ; depart : le moment où le cercle apparaît --}}
    <div class="cercles" aria-hidden="true">
        <span style="--x: 88%; --y: -12%; --t: clamp(170px, 24vw, 340px); --dx: -70px; --dy: 60px; --depart: .5s; --duree: 11s; --fond: var(--nuit-600); --o: .38"></span>
        <span style="--x: -7%; --y: 66%; --t: clamp(150px, 20vw, 290px); --dx: 80px; --dy: -50px; --depart: 1s; --duree: 13s; --c: var(--nuit-300); --trait: 2px; --o: .5"></span>
        <span class="onde" style="--x: 53%; --y: 9%; --t: 26px; --dx: 60px; --dy: 40px; --depart: 2s; --duree: 8s; --c: var(--mangue-vive); --fond: var(--mangue-vive)"></span>
        <span style="--x: 47%; --y: 80%; --t: clamp(70px, 8vw, 116px); --dx: 60px; --dy: -46px; --depart: 2.5s; --duree: 9s; --c: var(--mangue-vive); --trait: 3px; --o: .75"></span>
        <span class="onde" style="--x: 93%; --y: 72%; --t: 18px; --dx: -50px; --dy: -60px; --depart: 3s; --duree: 7s; --c: var(--nuit-100); --fond: var(--nuit-100)"></span>
        <span style="--x: 24%; --y: 5%; --t: 44px; --dx: -70px; --dy: 24px; --depart: 4s; --duree: 10s; --fond: var(--nuit-600); --o: .7"></span>
    </div>
    <div class="container py-5">
        <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7">
                <h1>{{ __('Gérez votre stock, vos ventes et vos crédits') }} {{ __('en toute simplicité.') }}</h1>
                <p class="lead mt-4">{{ __("Remplacez le cahier par une application simple : le stock baisse tout seul à chaque vente, les dettes de vos clients sont suivies, et vous voyez votre situation d'un coup d'œil.") }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-vendre btn-lg" href="{{ $entree }}">{{ $libelleEntree }}</a>
                    <a class="btn btn-clair btn-lg" href="#fonctions">{{ __('Découvrir les fonctions') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="imprimante" role="img" aria-label="{{ __('Exemple de ticket de vente') }}">
                    <div class="fente"></div>
                    <div class="sortie">
                        <div class="papier">
                            <div class="text-center mb-3">
                                <img src="{{ asset('img/logo.png') }}" alt="" width="104" height="104">
                                <div class="small text-muted">{{ __('Exemple de ticket') }}</div>
                            </div>
                            @foreach ([['2 × Riz 1 kg', '2 000'], ['1 × Huile 1 L', '1 800'], ['4 × Pain', '300']] as [$nom, $prix])
                                <div class="rang"><span>{{ $nom }}</span><span>{{ $prix }}</span></div>
                            @endforeach
                            <div class="rang total"><span>{{ __('Total') }}</span><span>4 100 FCFA</span></div>
                            <div class="text-center mt-3">{{ __('Merci et à bientôt !') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- L'étagère --}}
<div class="etagere" aria-hidden="true">
    <div class="defile">
        @foreach ([1, 2] as $tour)
            @foreach ([['riz-1-kg', 'Riz 1 kg', '1 000'], ['huile-1-l', 'Huile 1 L', '1 800'], ['pain', 'Pain', '75'], ['boisson-gazeuse-50-cl', 'Boisson', '500'], ['sucre-1-kg', 'Sucre 1 kg', '1 200'],
                ['sardines-125-g', 'Sardines', '400'], ['savon-de-menage', 'Savon', '300'], ['cahier-100-pages', 'Cahier', '500'], ['biscuits', 'Biscuits', '100'], ['eau-minerale-15-l', 'Eau 1,5 L', '500']] as [$photo, $nom, $prix])
                <figure><img src="{{ asset("img/accueil/{$photo}.jpg") }}" alt="" width="168" height="168"><figcaption><span>{{ $nom }}</span><span>{{ $prix }} F</span></figcaption></figure>
            @endforeach
        @endforeach
    </div>
</div>

{{-- Fonctions --}}
<section id="fonctions" class="partie">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="sticky-lg-top" style="top: 110px; z-index: 0">{{ __('Fini le cahier, place à la clarté') }}</h2>
            </div>
            <div class="col-lg-8">
                <div class="row gx-5">
                    @foreach ([
                        ['bi-box-seam', 'Gestion du stock', 'Quantités à jour, historique des entrées et sorties, alerte quand un produit est bientôt épuisé.'],
                        ['bi-cart-plus', 'Vente rapide', 'Touchez les produits, le total se calcule tout seul, comptant ou à crédit.'],
                        ['bi-receipt', 'Ticket de vente', 'Un ticket à imprimer après chaque vente, avec le nom de votre boutique.'],
                        ['bi-cash-coin', 'Crédits et dettes', 'Dette de chaque client, paiements partiels en espèces, MTN MoMo ou Airtel Money.'],
                        ['bi-graph-up', 'Bénéfice et rapports', 'Ce que vous gagnez vraiment, par mois et par produit.'],
                        ['bi-wifi-off', 'Marche sans Internet', 'La vente continue pendant une coupure, puis part toute seule au retour du réseau.'],
                        ['bi-truck', 'Fournisseurs', "Contacts, horaires d'ouverture et produits fournis, au même endroit."],
                        ['bi-translate', 'Deux langues', "Toute l'application en français ou en lingala, d'un simple clic."],
                    ] as [$icone, $titre, $texte])
                        <div class="col-md-6"><div class="atout apparait">
                            <i class="bi {{ $icone }}"></i>
                            <div><h3>{{ __($titre) }}</h3><p class="text-muted mb-0">{{ __($texte) }}</p></div>
                        </div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Comment ça marche --}}
<section id="fonctionnement" class="partie bg-white">
    <div class="container">
        <h2 class="mb-5">{{ __('Comment ça marche') }}</h2>
        <div class="row g-4">
            @foreach ([
                ['Enregistrez vos produits', 'Ajoutez nom, prix, quantité et photo.'],
                ['Vendez', 'Choisissez les produits, comptant ou crédit.'],
                ['Suivez les dettes', 'Encaissez les paiements au fur et à mesure.'],
                ['Consultez vos rapports', "Voyez vos ventes et vos stocks en un coup d'œil."],
            ] as $i => [$titre, $texte])
                <div class="col-sm-6 col-lg-3 apparait">
                    <div class="etape-numero">{{ $i + 1 }}</div>
                    <h3 class="h5 fw-bold">{{ __($titre) }}</h3>
                    <p class="text-muted">{{ __($texte) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Profils et bon à savoir --}}
<section class="partie">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 apparait">
                <h2 class="mb-4">{{ __('Deux profils, des droits clairs') }}</h2>
                <div class="atout"><i class="bi bi-person-gear"></i><div><h3>{{ __('Gérant') }}</h3><p class="text-muted mb-0">{{ __('Accès complet : produits, prix, fournisseurs, rapports et statistiques.') }}</p></div></div>
                <div class="atout"><i class="bi bi-person-check"></i><div><h3>{{ __('Vendeur') }}</h3><p class="text-muted mb-0">{{ __('Enregistre les ventes et les paiements, consulte le stock et les clients.') }}</p></div></div>
            </div>
            <div class="col-lg-6 apparait">
                <h2 class="mb-4">{{ __('Bon à savoir') }}</h2>
                @foreach ([
                    'Tous les prix sont en FCFA.',
                    'Le stock ne peut jamais devenir négatif.',
                    'Un paiement ne peut pas dépasser la dette du client.',
                    'Un produit déjà vendu est archivé, jamais effacé.',
                    'Chaque vente garde le prix du jour où elle a été faite.',
                ] as $point)
                    <div class="ligne-liste justify-content-start"><i class="bi bi-check-lg text-success"></i><span>{{ __($point) }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Appel final --}}
<section class="pb-5">
    <div class="container">
        <div class="bloc-cta d-flex flex-wrap justify-content-between align-items-center gap-4 apparait">
            <h2 class="mb-0 fw-bold">{{ __('Prêt à remplacer le cahier ?') }}</h2>
            <a class="btn btn-primary btn-lg" href="{{ $entree }}">{{ $libelleEntree }}</a>
        </div>
    </div>
</section>
@endsection
