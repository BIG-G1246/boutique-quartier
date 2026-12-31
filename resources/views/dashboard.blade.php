@extends('layouts.app')

@section('titre', __('Tableau de bord'))

@section('contenu')
@php($fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA')

@php($argent = fn ($n) => number_format($n, 0, ',', ' '))

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ __('Mbote, :nom', ['nom' => auth()->user()->name]) }}</h1>
        <div class="text-muted">{{ __('Voici votre boutique au :date.', ['date' => now()->format('d/m/Y')]) }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('caisse.index') }}"><i class="bi bi-cash-stack me-2"></i>{{ __('Caisse du jour') }}</a>
        <a class="btn btn-outline-primary" href="{{ route('produits.create') }}"><i class="bi bi-plus-lg me-2"></i>{{ __('Ajouter un produit') }}</a>
    </div>
</div>

@php($reprise = storage_path('app/reprise.txt'))
@if (config('boutique.pc') && is_file($reprise) && filemtime($reprise) > now()->subDays(3)->timestamp)
    <div class="alert alert-warning">{{ __('Le fichier des données était abîmé. La boutique a repris la sauvegarde du :date : vérifiez vos dernières ventes.', ['date' => file_get_contents($reprise)]) }}</div>
@endif

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="caisse">
            <div>
                <div class="mb-2">{{ __('Ventes du jour') }}</div>
                <div class="montant"><span data-compte="{{ (int) $ventesJour }}">{{ $argent($ventesJour) }}</span> <small>FCFA</small></div>
                <div class="mt-2">{{ __(':count vente(s)', ['count' => $nbVentesJour]) }}</div>
            </div>
            <div class="mt-4"><a class="btn btn-vendre btn-lg" href="{{ route('ventes.create') }}"><i class="bi bi-cart-plus me-2"></i>{{ __('Nouvelle vente') }}</a></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="row g-3 g-lg-4 h-100">
            <div class="col-6"><div class="carte chiffre">
                <div class="text-muted">{{ __('Ventes du mois') }}</div>
                <div class="montant">{{ $argent($ventesMois) }} <small>FCFA</small></div>
            </div></div>
            <div class="col-6"><div class="carte chiffre">
                <div class="text-muted">{{ __('Bénéfice du mois') }}</div>
                <div class="montant {{ $benefice < 0 ? 'text-danger' : 'text-success' }}">{{ $argent($benefice) }} <small>FCFA</small></div>
                @if ($charges > 0) <div class="small text-muted">{{ __('Après dépenses : :montant', ['montant' => $fcfa($benefice - $charges)]) }}</div> @endif
                @if ($sansCout > 0) <div class="small text-warning-emphasis">{{ __("Calcul incomplet : :montant de ventes sans prix d'achat.", ['montant' => $fcfa($sansCout)]) }}</div> @endif
            </div></div>
            <div class="col-6"><div class="carte chiffre">
                <div class="text-muted">{{ __('Dettes à recouvrer') }}</div>
                <div class="montant {{ $dettes > 0 ? 'text-danger' : '' }}">{{ $argent($dettes) }} <small>FCFA</small></div>
                <a class="lien" href="{{ route('clients.index') }}">{{ __('Voir les clients') }}</a>
            </div></div>
            <div class="col-6"><div class="carte chiffre">
                <div class="text-muted">{{ __('Produits en stock bas') }}</div>
                <div class="montant {{ $alertes->count() > 0 ? 'text-danger' : '' }}">{{ $alertes->count() }}</div>
                <a class="lien" href="{{ route('produits.index') }}">{{ __('Voir les produits') }}</a>
            </div></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="carte p-4 h-100">
            <h2 class="h6 mb-4">{{ __('Ventes des 7 derniers jours') }} <span class="text-muted fw-normal">(FCFA)</span></h2>
            <div class="barres">
                @foreach ($semaine as $i => $jour)
                    <div class="{{ $loop->last ? 'aujourdhui' : '' }}">
                        <span>{{ $jour['total'] > 0 ? $argent($jour['total']) : '' }}</span>
                        <div class="barre" style="height: {{ round($jour['total'] / $maxSemaine * 76) }}%; --i: {{ $i }}"></div>
                        <span>{{ $jour['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Alertes de stock') }}</h2>
            @forelse ($alertes->take(6) as $produit)
                <div class="ligne-liste">
                    <a class="text-decoration-none" href="{{ route('stock.show', $produit) }}">{{ $produit->nom }}</a>
                    <span class="badge text-bg-danger">{{ $produit->stock }} / {{ $produit->seuil_alerte }}</span>
                </div>
            @empty
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>{{ __('Aucune alerte : tous les stocks sont suffisants.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Produits les plus vendus (ce mois)') }}</h2>
            @forelse ($plusVendus as $i => $ligne)
                <div class="ligne-liste">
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
            <h2 class="h6 text-muted mb-3">{{ __('Ventes par catégorie (ce mois)') }}</h2>
            @php($totalCategories = max(1, $parCategorie->sum('montant')))
            @forelse ($parCategorie as $ligne)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>{{ __($categories[$ligne->categorie] ?? $ligne->categorie) }}</span>
                        <span class="fw-semibold">{{ round($ligne->montant / $totalCategories * 100) }} %</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar" style="width: {{ round($ligne->montant / $totalCategories * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune vente ce mois-ci.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Clients les plus endettés') }}</h2>
            @forelse ($endettes as $client)
                <div class="ligne-liste">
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