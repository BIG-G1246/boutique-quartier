@extends('layouts.app')

@section('titre', __('Nouvelle vente'))

@section('contenu')
@php
    $icones = ['boissons' => 'bi-cup-straw', 'alimentaire' => 'bi-basket', 'hygiene' => 'bi-droplet', 'petits_articles' => 'bi-pencil', 'autres' => 'bi-grid'];
@endphp

<h1 class="h3 mb-4">{{ __('Nouvelle vente') }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('ventes.store') }}" class="row g-4" id="vente">
    @csrf
    <input type="hidden" name="reference" id="reference">

    <div class="col-lg-7 col-xl-8">
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" id="chercher" class="form-control" placeholder="{{ __('Rechercher un produit') }}" aria-label="{{ __('Rechercher un produit') }}" autocomplete="off">
        </div>
        <div class="filtres mb-3">
            <button type="button" class="filtre active" data-categorie="">{{ __('Tous les produits') }}</button>
            @foreach ($categories as $cle => $libelle)
                @if ($produits->contains('categorie', $cle))
                    <button type="button" class="filtre" data-categorie="{{ $cle }}">{{ __($libelle) }}</button>
                @endif
            @endforeach
        </div>
        <div class="rayon" id="rayon">
            @foreach ($produits as $p)
                <button type="button" class="article" data-id="{{ $p->id }}" data-nom="{{ $p->nom }}" data-prix="{{ $p->prix_vente }}" data-stock="{{ $p->stock }}" data-categorie="{{ $p->categorie }}" @disabled($p->stock <= 0)>
                    @if ($p->photo)
                        <img class="photo" src="{{ asset('photos/produits/' . $p->photo) }}" alt="" loading="lazy">
                    @else
                        <span class="photo"><i class="bi {{ $icones[$p->categorie] ?? 'bi-box' }}"></i></span>
                    @endif
                    <span class="compte"></span>
                    <span class="infos">
                        <span class="nom">{{ $p->nom }}</span>
                        <small class="{{ $p->stockBas() ? 'text-danger' : 'text-muted' }}"><span class="reste">{{ $p->stock }}</span> {{ __('en stock') }}</small>
                        <span class="prix">{{ number_format($p->prix_vente, 0, ',', ' ') }} FCFA</span>
                    </span>
                </button>
            @endforeach
        </div>
        <p class="text-muted d-none" id="aucun">{{ __('Aucun produit trouvé.') }}</p>
    </div>

    <div class="col-lg-5 col-xl-4" id="panier">
        <div class="carte panier p-4">
            <h2 class="h6">{{ __('Panier') }}</h2>
            <p class="text-muted my-4" id="vide">{{ __('Touchez un produit pour commencer la vente.') }}</p>
            <div id="lignes"></div>

            <div class="choix my-4" role="radiogroup" aria-label="{{ __('Type de vente') }}">
                <input type="radio" class="visually-hidden" name="type_paiement" id="comptant" value="comptant" @checked(old('type_paiement', 'comptant') === 'comptant')>
                <label for="comptant">{{ __('Comptant') }}</label>
                <input type="radio" class="visually-hidden" name="type_paiement" id="credit" value="credit" @checked(old('type_paiement') === 'credit')>
                <label for="credit">{{ __('À crédit') }}</label>
            </div>

            <div class="mb-4" id="bloc-mode">
                <label for="mode_paiement" class="form-label">{{ __('Payé avec') }}</label>
                <select id="mode_paiement" name="mode_paiement" class="form-select">
                    @foreach ($modes as $cle => $libelle) <option value="{{ $cle }}" @selected(old('mode_paiement') === $cle)>{{ __($libelle) }}</option> @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <label for="client_id" class="form-label">{{ __('Client') }} <span id="aide-client" class="text-danger d-none">{{ __('(obligatoire à crédit)') }}</span></label>
                <a class="small" id="nouveau-client" href="{{ route('clients.create', ['retour' => 'vente']) }}">{{ __('+ Nouveau client') }}</a>
            </div>
            <select id="client_id" name="client_id" class="form-select">
                <option value="">{{ __('— Aucun —') }}</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected((int) old('client_id', $clientChoisi) === $client->id)>{{ $client->nom }}</option>
                @endforeach
            </select>

            <div class="d-flex justify-content-between align-items-baseline mt-4 mb-3">
                <span>{{ __('Total') }}</span>
                <span id="total" class="fs-3 fw-bold montant">0 FCFA</span>
            </div>
            <button class="btn btn-vendre btn-lg w-100" id="valider" disabled>{{ __('Enregistrer la vente') }}</button>
        </div>
    </div>
</form>

<a href="#panier" class="barre-panier d-lg-none" id="barre-panier" hidden><span><i class="bi bi-cart3 me-2"></i><span id="barre-nombre"></span></span><span id="barre-total"></span></a>

{{-- Vente gardée sur l'appareil quand le serveur ne répond pas --}}
<div class="modal fade" id="fenetre-attente" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body p-4 text-center">
        <svg class="coche" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="32"/><path d="M20 33l8 8 16-18"/></svg>
        <h2 class="h4 fw-bold">{{ __('Vente gardée sur cet appareil') }}</h2>
        <p class="text-muted">{{ __('Pas de connexion pour le moment. Elle sera envoyée toute seule au retour du réseau.') }}</p>
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-primary btn-lg" id="ticket-provisoire"><i class="bi bi-printer me-2"></i>{{ __('Imprimer le ticket') }}</button>
            <button type="button" class="btn btn-vendre" id="autre-vente">{{ __('Nouvelle vente') }}</button>
        </div>
    </div></div></div>
</div>

@php
    $anciennes = array_values((array) old('lignes', []));
    $ancienneReference = old('reference');
    $textesVente = ['retirer' => __('Retirer'), 'moins' => __('Enlever un'), 'plus' => __('Ajouter un'), 'quantite' => __('Quantité'), 'articles' => __('article(s)')];
@endphp
<script>
    const anciennes = @json($anciennes);
    const ancienneReference = @json($ancienneReference);
    const textesVente = @json($textesVente);
</script>
@endsection
