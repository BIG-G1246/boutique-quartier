@extends('layouts.app')

@section('titre', __('Tableau de bord'))

@section('contenu')
@php($fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">{{ __('Tableau de bord') }}</h1>
        <div class="text-muted">{{ __('Mbote, :nom', ['nom' => auth()->user()->name]) }} · {{ now()->format('d/m/Y') }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="{{ route('ventes.create') }}"><i class="bi bi-cart-plus me-1"></i>{{ __('Nouvelle vente') }}</a>
        <a class="btn btn-outline-primary" href="{{ route('produits.create') }}"><i class="bi bi-plus-lg me-1"></i>{{ __('Ajouter un produit') }}</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase">{{ __('Ventes du jour') }}</div>
            <div class="fs-3 fw-bold">{{ $fcfa($ventesJour) }}</div>
            <div class="text-muted small">{{ __(':count vente(s)', ['count' => $nbVentesJour]) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase">{{ __('Ventes du mois') }}</div>
            <div class="fs-3 fw-bold">{{ $fcfa($ventesMois) }}</div>
            <div class="small"><span class="text-muted">{{ __('Bénéfice du mois') }} :</span> <strong class="{{ $benefice < 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($benefice) }}</strong></div>
            @if ($sansCout > 0) <div class="small text-warning-emphasis">{{ __("Calcul incomplet : :montant de ventes sans prix d'achat.", ['montant' => $fcfa($sansCout)]) }}</div> @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase">{{ __('Dettes à recouvrer') }}</div>
            <div class="fs-3 fw-bold {{ $dettes > 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($dettes) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase">{{ __('Produits en stock bas') }}</div>
            <div class="fs-3 fw-bold {{ $alertes->count() > 0 ? 'text-danger' : 'text-success' }}">{{ $alertes->count() }}</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Ventes des 7 derniers jours') }}</h2>
            @foreach ($semaine as $jour)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="text-muted small" style="width:48px">{{ $jour['label'] }}</div>
                    <div class="progress flex-grow-1" style="height:18px">
                        <div class="progress-bar" style="width: {{ round($jour['total'] / $maxSemaine * 100) }}%"></div>
                    </div>
                    <div class="small fw-semibold text-end" style="width:110px">{{ $fcfa($jour['total']) }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Alertes de stock') }}</h2>
            @forelse ($alertes as $produit)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <a class="text-decoration-none" href="{{ route('stock.show', $produit) }}">{{ $produit->nom }}</a>
                    <span class="badge text-bg-danger">{{ $produit->stock }} / {{ $produit->seuil_alerte }}</span>
                </div>
            @empty
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>{{ __('Aucune alerte : tous les stocks sont suffisants.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Produits les plus vendus (ce mois)') }}</h2>
            @forelse ($plusVendus as $i => $ligne)
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span><span class="text-muted me-2">{{ $i + 1 }}.</span>{{ $ligne->nom }}</span>
                    <span class="fw-semibold">{{ __(':qte vendu(s)', ['qte' => $ligne->quantite_vendue]) }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune vente ce mois-ci.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Ventes par catégorie (ce mois)') }}</h2>
            @php($totalCategories = max(1, $parCategorie->sum('montant')))
            @forelse ($parCategorie as $ligne)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>{{ __($categories[$ligne->categorie] ?? $ligne->categorie) }}</span>
                        <span class="fw-semibold">{{ round($ligne->montant / $totalCategories * 100) }} %</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-success" style="width: {{ round($ligne->montant / $totalCategories * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune vente ce mois-ci.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Clients les plus endettés') }}</h2>
            @forelse ($endettes as $client)
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <a class="text-decoration-none" href="{{ route('clients.show', $client) }}">{{ $client->nom }}</a>
                    <span class="fw-semibold text-danger">{{ $fcfa($client->dette()) }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune dette.') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection