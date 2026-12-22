@extends('layouts.app')

@section('titre', __('Produits'))

@section('contenu')
@php
    $icones = ['boissons' => 'bi-cup-straw', 'alimentaire' => 'bi-basket', 'hygiene' => 'bi-droplet', 'petits_articles' => 'bi-pencil', 'autres' => 'bi-grid'];
    $parametres = fn ($cat) => array_filter(['categorie' => $cat, 'q' => $recherche ?: null]);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-0">{{ __('Produits en stock') }}</h1>
        <div class="text-muted">{{ __(':count produit(s)', ['count' => $produits->count()]) }}
            @if ($nbAlertes > 0)
                <span class="text-danger fw-semibold ms-2"><i class="bi bi-exclamation-triangle"></i> {{ __(':count bientôt épuisé(s)', ['count' => $nbAlertes]) }}</span>
            @endif
        </div>
    </div>
    @can('gerer')
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('produits.archives') }}"><i class="bi bi-archive me-1"></i>{{ __('Archives') }} ({{ $nbArchives }})</a>
            <a class="btn btn-primary" href="{{ route('produits.create') }}"><i class="bi bi-plus-lg me-1"></i>{{ __('Ajouter un produit') }}</a>
        </div>
    @endcan
</div>

<div class="filtres mb-3">
    <a class="filtre {{ ! $categorie ? 'active' : '' }}" href="{{ route('produits.index', $parametres(null)) }}">{{ __('Tous les produits') }} <small>{{ $comptes->sum() }}</small></a>
    @foreach ($categories as $cle => $libelle)
        <a class="filtre {{ $categorie === $cle ? 'active' : '' }}" href="{{ route('produits.index', $parametres($cle)) }}"><i class="bi {{ $icones[$cle] ?? 'bi-grid' }}"></i>{{ __($libelle) }} <small>{{ $comptes[$cle] ?? 0 }}</small></a>
    @endforeach
</div>

<form method="GET" action="{{ route('produits.index') }}" class="row g-2 mb-4">
    @if ($categorie) <input type="hidden" name="categorie" value="{{ $categorie }}"> @endif
    <div class="col-sm-8 col-md-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="q" value="{{ $recherche }}" class="form-control" placeholder="{{ __('Rechercher un produit') }}">
        </div>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">{{ __('Rechercher') }}</button>
        @if ($recherche !== '' || $categorie)
            <a class="btn btn-link" href="{{ route('produits.index') }}">{{ __('Effacer') }}</a>
        @endif
    </div>
</form>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th></th>
                    <th>{{ __('Produit') }}</th>
                    <th>{{ __('Catégorie') }}</th>
                    <th class="text-end">{{ __('Prix') }}</th>
                    @can('gerer') <th class="text-end">{{ __('Prix d\'achat') }}</th> @endcan
                    <th class="text-end">{{ __('Stock') }}</th>
                    <th>{{ __('État') }}</th>
                    @can('gerer') <th class="text-end">{{ __('Actions') }}</th> @endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($produits as $produit)
                    <tr>
                        <td style="width:56px">
                            @if ($produit->photo)
                                <img src="{{ asset('photos/produits/' . $produit->photo) }}" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover">
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-secondary" style="width:44px;height:44px"><i class="bi {{ $icones[$produit->categorie] ?? 'bi-box' }}"></i></span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $produit->nom }}</td>
                        <td>{{ __($categories[$produit->categorie] ?? $produit->categorie) }}</td>
                        <td class="text-end text-nowrap">{{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA</td>
                        @can('gerer') <td class="text-end text-nowrap text-muted">{{ $produit->prix_achat === null ? '—' : number_format($produit->prix_achat, 0, ',', ' ') . ' FCFA' }}</td> @endcan
                        <td class="text-end">{{ $produit->stock }}</td>
                        <td>
                            @if ($produit->stockBas())
                                <span class="badge text-bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>{{ __('Stock bas') }}</span>
                            @else
                                <span class="badge text-bg-success">{{ __('En stock') }}</span>
                            @endif
                        </td>
                        @can('gerer')
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-success" href="{{ route('stock.show', $produit) }}"><i class="bi bi-box-arrow-in-down"></i> {{ __('Stock') }}</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('produits.edit', $produit) }}"><i class="bi bi-pencil"></i> {{ __('Modifier') }}</a>
                                <form method="POST" action="{{ route('produits.archiver', $produit) }}" class="d-inline"
                                      data-confirm="{{ __('Archiver ce produit ? Il sera déplacé dans les archives et pourra être restauré à tout moment.') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="{{ __('Archiver') }}"><i class="bi bi-archive"></i></button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">{{ __('Aucun produit trouvé.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection