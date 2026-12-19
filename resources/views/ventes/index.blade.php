@extends('layouts.app')

@section('titre', __('Historique des ventes'))

@section('contenu')
@php($fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">{{ __('Historique des ventes') }}</h1>
    <a class="btn btn-primary" href="{{ route('ventes.create') }}"><i class="bi bi-cart-plus me-1"></i>{{ __('Nouvelle vente') }}</a>
</div>

<form method="GET" action="{{ route('ventes.index') }}" class="carte p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="du">{{ __('Du') }}</label>
            <input type="date" id="du" name="du" value="{{ $du }}" class="form-control">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="au">{{ __('Au') }}</label>
            <input type="date" id="au" name="au" value="{{ $au }}" class="form-control">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1" for="type">{{ __('Type') }}</label>
            <select id="type" name="type" class="form-select">
                <option value="">{{ __('Tous les types') }}</option>
                <option value="comptant" @selected($type === 'comptant')>{{ __('Comptant') }}</option>
                <option value="credit" @selected($type === 'credit')>{{ __('À crédit') }}</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1" for="client">{{ __('Client') }}</label>
            <select id="client" name="client" class="form-select">
                <option value="">{{ __('Tous les clients') }}</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected($clientId === $client->id)>{{ $client->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button class="btn btn-outline-primary flex-grow-1">{{ __('Filtrer') }}</button>
            <a class="btn btn-link" href="{{ route('ventes.index') }}">{{ __('Effacer') }}</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="carte p-3"><div class="text-muted small text-uppercase">{{ __('Nombre de ventes') }}</div><div class="fs-4 fw-bold">{{ $totaux->nb }}</div></div>
    </div>
    <div class="col-md-4">
        <div class="carte p-3"><div class="text-muted small text-uppercase">{{ __('Total des ventes') }}</div><div class="fs-4 fw-bold">{{ $fcfa($totaux->somme) }}</div></div>
    </div>
    <div class="col-md-4">
        <div class="carte p-3"><div class="text-muted small text-uppercase">{{ __('Dont à crédit') }}</div><div class="fs-4 fw-bold text-warning">{{ $fcfa($totaux->credit) }}</div></div>
    </div>
</div>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>{{ __('N°') }}</th><th>{{ __('Date') }}</th><th>{{ __('Client') }}</th><th>{{ __('Type') }}</th><th>{{ __('Vendeur') }}</th><th class="text-end">{{ __('Total') }}</th><th></th></tr></thead>
            <tbody>
            @forelse ($ventes as $vente)
                <tr>
                    <td>#{{ $vente->id }}</td>
                    <td>{{ $vente->date_vente->format('d/m/Y H:i') }}</td>
                    <td>{{ $vente->client->nom ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $vente->type_paiement === 'credit' ? 'text-bg-warning' : 'text-bg-success' }}">
                            {{ $vente->type_paiement === 'credit' ? __('À crédit') : __('Comptant') }}
                        </span>
                    </td>
                    <td>{{ $vente->user->name }}</td>
                    <td class="text-end fw-semibold">{{ $fcfa($vente->total) }}</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('ventes.show', $vente) }}"><i class="bi bi-eye"></i> {{ __('Voir') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('Aucune vente trouvée.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-2 pt-3">{{ $ventes->links() }}</div>
</div>
@endsection