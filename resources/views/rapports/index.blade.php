@extends('layouts.app')

@section('titre', __('Rapports'))

@section('contenu')
@php
    $fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA';
    $debut = \Carbon\Carbon::parse($du)->format('d/m/Y');
    $fin = \Carbon\Carbon::parse($au)->format('d/m/Y');
    $moisDernier = now()->subMonthNoOverflow();
    $raccourcis = [
        __("Aujourd'hui") => [now()->toDateString(), now()->toDateString()],
        __('Ce mois')     => [now()->startOfMonth()->toDateString(), now()->toDateString()],
        __('Mois dernier') => [$moisDernier->copy()->startOfMonth()->toDateString(), $moisDernier->copy()->endOfMonth()->toDateString()],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-0">{{ __("Rapport d'activité") }}</h1>
        <div class="text-muted">{{ __('Rapport du :du au :au', ['du' => $debut, 'au' => $fin]) }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
        <a class="btn btn-outline-primary" href="{{ route('rapports.export', ['du' => $du, 'au' => $au]) }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('Ventes pour Excel') }}</a>
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>{{ __('Imprimer') }}</button>
    </div>
</div>

<form method="GET" action="{{ route('rapports.index') }}" class="carte p-3 mb-4 no-print">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-2"><label class="form-label small mb-1" for="du">{{ __('Du') }}</label><input type="date" id="du" name="du" value="{{ $du }}" class="form-control"></div>
        <div class="col-6 col-md-2"><label class="form-label small mb-1" for="au">{{ __('Au') }}</label><input type="date" id="au" name="au" value="{{ $au }}" class="form-control"></div>
        <div class="col-12 col-md-2 d-grid"><button class="btn btn-primary">{{ __('Afficher') }}</button></div>
        <div class="col-12 col-md-6 d-flex flex-wrap gap-2 justify-content-md-end">
            @foreach ($raccourcis as $libelle => [$a, $b])
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('rapports.index', ['du' => $a, 'au' => $b]) }}">{{ $libelle }}</a>
            @endforeach
        </div>
    </div>
</form>

<div class="row g-4 mb-4">
    <div class="col-6 col-xl"><div class="carte p-3 h-100"><div class="text-muted small">{{ __('Nombre de ventes') }}</div><div class="fs-4 fw-bold">{{ $resume->nb }}</div>
        @if ($annulees > 0) <a class="small" href="{{ route('ventes.index', ['type' => 'annulee', 'du' => $du, 'au' => $au]) }}">{{ __(':count vente(s) annulée(s)', ['count' => $annulees]) }}</a> @endif</div></div>
    <div class="col-6 col-xl"><div class="carte p-3 h-100"><div class="text-muted small">{{ __('Total des ventes') }}</div><div class="fs-4 fw-bold">{{ $fcfa($resume->total) }}</div>
        <div class="small text-muted">{{ __('Dont comptant') }} : {{ $fcfa($resume->comptant) }}<br>{{ __('Dont à crédit') }} : {{ $fcfa($resume->credit) }}</div></div></div>
    <div class="col-6 col-xl"><div class="carte p-3 h-100"><div class="text-muted small">{{ __('Bénéfice') }}</div><div class="fs-4 fw-bold {{ $benefice < 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($benefice) }}</div>
        @if ($sansCout > 0) <div class="small text-warning-emphasis">{{ __("Calcul incomplet : :montant de ventes sans prix d'achat.", ['montant' => $fcfa($sansCout)]) }}</div> @endif</div></div>
    <div class="col-6 col-xl"><div class="carte p-3 h-100"><div class="text-muted small">{{ __('Argent encaissé') }}</div><div class="fs-4 fw-bold text-success">{{ $fcfa($totalEncaisse) }}</div>
        <div class="small text-muted">{{ __('(comptant + dettes payées)') }}</div></div></div>
    <div class="col-6 col-xl"><div class="carte p-3 h-100"><div class="text-muted small">{{ __('Dettes en cours') }}</div><div class="fs-4 fw-bold {{ $dettes > 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($dettes) }}</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Produits les plus vendus') }}</h2>
            @forelse ($plusVendus as $i => $l)
                <div class="ligne-liste">
                    <span><span class="text-muted me-2">{{ $i + 1 }}.</span>{{ $l->nom }}</span>
                    <span><strong>{{ __(':qte vendu(s)', ['qte' => $l->qte_vendue]) }}</strong> · {{ $fcfa($l->montant) }}
                        <small class="text-muted d-block text-end">{{ __('Bénéfice') }} : {{ $l->sans_cout > 0 ? __("prix d'achat inconnu") : $fcfa($l->benefice) }}</small></span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune donnée sur cette période.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Ventes par catégorie') }}</h2>
            @php($totalCat = max(1, $parCategorie->sum('montant')))
            @forelse ($parCategorie as $l)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>{{ __($categories[$l->categorie] ?? $l->categorie) }}</span>
                        <span class="fw-semibold">{{ $fcfa($l->montant) }} · {{ round($l->montant / $totalCat * 100) }} %</span>
                    </div>
                    <div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ round($l->montant / $totalCat * 100) }}%"></div></div>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune donnée sur cette période.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<div class="carte p-4 mb-4">
    <div class="row g-4">
        <div class="col-lg-7">
            <h2 class="h6 text-muted mb-3">{{ __('Dépenses de la période') }}</h2>
            @forelse ($depenses as $cle => $montant)
                <div class="ligne-liste"><span>{{ __($libellesDepenses[$cle] ?? $cle) }}
                    @if (in_array($cle, \App\Models\Depense::HORS_RESULTAT, true)) <small class="text-muted">({{ __('pas dans le résultat') }})</small> @endif</span><strong>{{ $fcfa($montant) }}</strong></div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune dépense sur cette période.') }} <a href="{{ route('caisse.index') }}">{{ __('Ajouter une dépense') }}</a></p>
            @endforelse
        </div>
        <div class="col-lg-5">
            <h2 class="h6 text-muted mb-3">{{ __('Résultat après dépenses') }}</h2>
            <div class="fs-3 fw-bold {{ $resultat < 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($resultat) }}</div>
            <div class="text-muted small">{{ __('Bénéfice :benefice, moins :charges de dépenses.', ['benefice' => $fcfa($benefice), 'charges' => $fcfa($charges)]) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Ventes par vendeur') }}</h2>
            @forelse ($parVendeur as $l)
                <div class="ligne-liste"><span>{{ $l->name }} <small class="text-muted">({{ __(':count vente(s)', ['count' => $l->nb]) }})</small></span><strong>{{ $fcfa($l->montant) }}</strong></div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune donnée sur cette période.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Paiements reçus par mode') }}</h2>
            @forelse ($encaisse as $mode => $montant)
                <div class="ligne-liste"><span>{{ __($modes[$mode] ?? $mode) }}</span><strong>{{ $fcfa($montant) }}</strong></div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune donnée sur cette période.') }}</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-muted mb-3">{{ __('Stock à réapprovisionner') }}</h2>
            @forelse ($aReapprovisionner as $p)
                <div class="ligne-liste">
                    <span>{{ $p->nom }}<br><small class="text-muted">{{ $p->fournisseur->nom ?? '—' }}</small></span>
                    <span class="badge text-bg-danger align-self-center">{{ $p->stock }} / {{ $p->seuil_alerte }}</span>
                </div>
            @empty
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>{{ __('Aucune alerte : tous les stocks sont suffisants.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<p class="text-muted small text-center mt-4 mb-0">{{ __('Édité le :date', ['date' => now()->format('d/m/Y H:i')]) }}</p>
@endsection