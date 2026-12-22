@extends('layouts.app')

@section('titre', __('Vente n° :id', ['id' => $vente->id]))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ __('Vente n° :id', ['id' => $vente->id]) }}</h1>
        <div class="text-muted">{{ $vente->date_vente->format('d/m/Y H:i') }} · {{ __('par') }} {{ $vente->user->name }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('ventes.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="carte p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('Produit') }}</th><th class="text-end">{{ __('Prix unitaire') }}</th><th class="text-end">{{ __('Quantité') }}</th><th class="text-end">{{ __('Sous-total') }}</th></tr></thead>
                    <tbody>
                    @foreach ($vente->lignes as $ligne)
                        <tr>
                            <td>{{ $ligne->produit->nom }}</td>
                            <td class="text-end">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="text-end">{{ $ligne->quantite }}</td>
                            <td class="text-end">{{ number_format($ligne->prix_unitaire * $ligne->quantite, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end">{{ __('Total') }}</th><th class="text-end fs-5">{{ number_format($vente->total, 0, ',', ' ') }} FCFA</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4">
            <div class="text-muted small">{{ __('Type de vente') }}</div>
            <div class="mb-3">
                <span class="badge {{ $vente->type_paiement === 'credit' ? 'text-bg-warning' : 'text-bg-success' }} fs-6">
                    {{ $vente->type_paiement === 'credit' ? __('À crédit') : __('Comptant') }}
                </span>
            </div>
            <div class="text-muted small">{{ __('Client') }}</div>
            <div>
                @if ($vente->client)
                    <a href="{{ route('clients.show', $vente->client) }}">{{ $vente->client->nom }}</a>
                @else
                    {{ __('Vente sans client') }}
                @endif
            </div>
            @can('gerer')
                @php($inconnu = $vente->lignes->contains(fn ($l) => $l->prix_achat === null))
                <div class="text-muted small mt-3">{{ __('Bénéfice') }}</div>
                <div class="fw-semibold">{{ $inconnu ? __("prix d'achat inconnu") : number_format($vente->lignes->sum(fn ($l) => $l->benefice()), 0, ',', ' ') . ' FCFA' }}</div>
            @endcan
        </div>
    </div>
</div>
@endsection