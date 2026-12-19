@extends('layouts.public')

@section('titre', __('Accueil'))

@section('contenu')
@php
    $entree = auth()->check()
        ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index'))
        : route('login');
    $libelleEntree = auth()->check() ? __("Ouvrir l'application") : __('Se connecter');
@endphp

{{-- Haut de page --}}
<section class="hero-nuit">
    <div class="container position-relative py-5">
        <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="pastille"><span class="point"></span>{{ __('Pour les boutiques de quartier du Congo-Brazzaville') }}</span>
                <h1 class="display-4 fw-bold mt-4">
                    {{ __('Gérez votre stock, vos ventes et vos crédits') }}
                    <span class="accent">{{ __('en toute simplicité.') }}</span>
                </h1>
                <p class="lead text-white-50 mt-3">
                    {{ __("Remplacez le cahier par une application simple : le stock baisse tout seul à chaque vente, les dettes de vos clients sont suivies, et vous voyez votre situation d'un coup d'œil.") }}
                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start mt-4">
                    <a class="btn btn-primary btn-lg px-4" href="{{ $entree }}">{{ $libelleEntree }}</a>
                    <a class="btn btn-outline-light btn-lg px-4" href="#fonctions">{{ __('Découvrir les fonctions') }}</a>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center justify-content-lg-start small text-white-50">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>{{ __('Prix en FCFA') }}</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>{{ __('Utilisable sur téléphone') }}</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>{{ __('Français et Lingála') }}</span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="apercu">
                    <div class="apercu-barre"><span></span><span></span><span></span></div>
                    <div class="p-3">
                        <div class="row g-2 mb-3">
                            <div class="col-6"><div class="mini"><div class="small text-muted">{{ __('Ventes du jour') }}</div><div class="fw-bold">45 000 FCFA</div></div></div>
                            <div class="col-6"><div class="mini"><div class="small text-muted">{{ __('Dettes à recouvrer') }}</div><div class="fw-bold text-danger">12 500 FCFA</div></div></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>Farine 1 kg</span><span class="badge text-bg-danger">{{ __('Stock bas') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>Riz 1 kg</span><span class="badge text-bg-success">{{ __('En stock') }}</span>
                        </div>
                        <div class="progress mt-3" style="height:10px"><div class="progress-bar" style="width:70%"></div></div>
                        <div class="progress mt-2" style="height:10px"><div class="progress-bar bg-success" style="width:45%"></div></div>
                    </div>
                    <div class="apercu-note">{{ __("Aperçu (données d'exemple)") }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="bande-drapeau"></div>
</section>

{{-- Pourquoi --}}
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">{{ __('Fini le cahier, place à la clarté') }}</h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-journal-check"></i></div>
                <h3 class="h5">{{ __("Plus d'oublis") }}</h3>
                <p class="text-muted mb-0">{{ __('Chaque vente et chaque dette est enregistrée avec sa date.') }}</p>
            </div></div>
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-bell"></i></div>
                <h3 class="h5">{{ __('Plus de rupture surprise') }}</h3>
                <p class="text-muted mb-0">{{ __('Une alerte vous prévient quand un produit est bientôt épuisé.') }}</p>
            </div></div>
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-chat-square-heart"></i></div>
                <h3 class="h5">{{ __('Plus de disputes sur les dettes') }}</h3>
                <p class="text-muted mb-0">{{ __('Vous voyez ce que chaque client doit, paiement après paiement.') }}</p>
            </div></div>
        </div>
    </div>
</section>

{{-- Fonctions --}}
<section id="fonctions" class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold">{{ __('Tout pour piloter votre boutique') }}</h2>
        <p class="text-center text-muted mb-4">{{ __('Des outils simples, pensés pour le commerce de quartier.') }}</p>
        <div class="row g-3">
            @foreach ([
                ['bi-box-seam', 'Gestion du stock', 'Quantités à jour, seuil d\'alerte par produit, catégories et photos.'],
                ['bi-lightning-charge', 'Vente rapide', 'Plusieurs produits par vente, total en direct, comptant ou à crédit.'],
                ['bi-cash-coin', 'Crédits et dettes', 'Dette de chaque client, paiements partiels en espèces, MTN MoMo ou Airtel Money.'],
                ['bi-person-vcard', 'Fiche client', 'Photo, téléphone, achats du mois, dette et historique complet.'],
                ['bi-truck', 'Fournisseurs', 'Contacts, horaires d\'ouverture et produits fournis, au même endroit.'],
                ['bi-graph-up-arrow', 'Rapports et statistiques', 'Chiffre d\'affaires par période, produits les plus vendus, ventes par catégorie.'],
                ['bi-translate', 'Deux langues', 'Toute l\'application en français ou en lingala, d\'un simple clic.'],
                ['bi-shield-lock', 'Accès sécurisé', 'Connexion obligatoire, rôles gérant et vendeur, mots de passe protégés.'],
            ] as [$icone, $titre, $texte])
                <div class="col-sm-6 col-lg-3">
                    <div class="carte p-4 h-100">
                        <div class="fonction-icone"><i class="bi {{ $icone }}"></i></div>
                        <h3 class="h6 fw-bold">{{ __($titre) }}</h3>
                        <p class="text-muted small mb-0">{{ __($texte) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Comment ça marche --}}
<section id="fonctionnement" class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">{{ __('Comment ça marche') }}</h2>
        <div class="row g-3">
            @foreach ([
                ['Enregistrez vos produits', 'Ajoutez nom, prix, quantité et photo.'],
                ['Vendez', 'Choisissez les produits, comptant ou crédit.'],
                ['Suivez les dettes', 'Encaissez les paiements au fur et à mesure.'],
                ['Consultez vos rapports', "Voyez vos ventes et vos stocks en un coup d'œil."],
            ] as $i => [$titre, $texte])
                <div class="col-sm-6 col-lg-3 text-center">
                    <div class="etape-numero">{{ $i + 1 }}</div>
                    <h3 class="h6 fw-bold">{{ __($titre) }}</h3>
                    <p class="text-muted small">{{ __($texte) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Photos --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">{{ __('Pensé pour les boutiques de quartier') }}</h2>
        <div class="row g-3">
            <div class="col-md-4">@include('partials.photo', ['fichier' => 'boutique.jpg', 'alt' => __('La boutique'), 'icone' => 'bi-shop'])<div class="text-center text-muted mt-2">{{ __('La boutique') }}</div></div>
            <div class="col-md-4">@include('partials.photo', ['fichier' => 'stock.jpg', 'alt' => __('Le stock'), 'icone' => 'bi-boxes'])<div class="text-center text-muted mt-2">{{ __('Le stock') }}</div></div>
            <div class="col-md-4">@include('partials.photo', ['fichier' => 'caisse.jpg', 'alt' => __('La caisse'), 'icone' => 'bi-cash-stack'])<div class="text-center text-muted mt-2">{{ __('La caisse') }}</div></div>
        </div>
    </div>
</section>

{{-- Profils et bon à savoir --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h4 fw-bold mb-3">{{ __('Deux profils, des droits clairs') }}</h2>
                <div class="carte p-4 mb-3">
                    <h3 class="h6 fw-bold"><i class="bi bi-person-gear text-primary me-2"></i>{{ __('Gérant') }}</h3>
                    <p class="text-muted mb-0">{{ __('Accès complet : produits, prix, fournisseurs, rapports et statistiques.') }}</p>
                </div>
                <div class="carte p-4">
                    <h3 class="h6 fw-bold"><i class="bi bi-person-check text-success me-2"></i>{{ __('Vendeur') }}</h3>
                    <p class="text-muted mb-0">{{ __('Enregistre les ventes et les paiements, consulte le stock et les clients.') }}</p>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="h4 fw-bold mb-3">{{ __('Bon à savoir') }}</h2>
                <div class="carte p-4">
                    @foreach ([
                        'Tous les prix sont en FCFA.',
                        'Le stock ne peut jamais devenir négatif.',
                        'Un paiement ne peut pas dépasser la dette du client.',
                        'Un produit déjà vendu est archivé, jamais effacé.',
                        'Chaque vente garde le prix du jour où elle a été faite.',
                    ] as $point)
                        <div class="d-flex gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <i class="bi bi-check-circle-fill text-success"></i><span>{{ __($point) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Appel final --}}
<section class="pb-5">
    <div class="container">
        <div class="bloc-cta text-center p-5">
            <h2 class="fw-bold">{{ __('Prêt à remplacer le cahier ?') }}</h2>
            <a class="btn btn-light btn-lg px-4 mt-3" href="{{ $entree }}">{{ $libelleEntree }}</a>
        </div>
    </div>
</section>
@endsection