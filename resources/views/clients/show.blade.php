@extends('layouts.app')

@section('titre', $client->nom)

@section('contenu')
@php($fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA')

<div class="carte p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            @if ($client->photo)
                <img src="{{ asset('photos/clients/' . $client->photo) }}" alt="" class="rounded-circle" style="width:88px;height:88px;object-fit:cover">
            @else
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fw-bold fs-2" style="width:88px;height:88px">{{ mb_strtoupper(mb_substr($client->nom, 0, 1)) }}</span>
            @endif
            <div>
                <h1 class="h3 mb-1">{{ $client->nom }}</h1>
                <div class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $client->telephone ?? __('Pas de téléphone') }}</div>
                <div class="text-muted small"><i class="bi bi-calendar3 me-1"></i>{{ __('Client depuis le') }} {{ $client->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('clients.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour') }}</a>
            <a class="btn btn-primary" href="{{ route('clients.edit', $client) }}"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="carte p-4 h-100">
            <div class="text-muted text-uppercase small">{{ __('Dette actuelle') }}</div>
            <div class="fs-3 fw-bold {{ $dette > 0 ? 'text-danger' : 'text-success' }}">{{ $fcfa($dette) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="carte p-4 h-100">
            <div class="text-muted text-uppercase small">{{ __('Total des achats du mois') }}</div>
            <div class="fs-3 fw-bold">{{ $fcfa($totalMois) }}</div>
            <div class="text-muted small">{{ __(':count achat(s) ce mois', ['count' => $achatsMois->count()]) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Encaisser un paiement') }}</h2>
            @if ($dette > 0)
                <form method="POST" action="{{ route('paiements.store', $client) }}" class="row g-2">
                    @csrf
                    <div class="col-12">
                        <input type="number" name="montant" min="1" max="{{ $dette }}" step="1" value="{{ old('montant') }}"
                               class="form-control @error('montant') is-invalid @enderror" placeholder="{{ __('Montant (FCFA)') }}" required>
                        @error('montant') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-7">
                        <select name="mode_paiement" class="form-select" required>
                            @foreach ($modes as $cle => $libelle)
                                <option value="{{ $cle }}" @selected(old('mode_paiement') === $cle)>{{ __($libelle) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5 d-grid"><button class="btn btn-success">{{ __('Encaisser') }}</button></div>
                </form>
            @else
                <p class="text-muted mb-0">{{ __("Ce client n'a aucune dette.") }}</p>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="carte p-3 h-100">
            <h2 class="h6 text-uppercase text-muted px-2 pt-2">{{ __('Achats de ce mois') }}</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Type') }}</th><th class="text-end">{{ __('Total') }}</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($achatsMois as $vente)
                        <tr>
                            <td>{{ $vente->date_vente->format('d/m/Y H:i') }}</td>
                            <td><span class="badge {{ $vente->type_paiement === 'credit' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $vente->type_paiement === 'credit' ? __('À crédit') : __('Comptant') }}</span></td>
                            <td class="text-end">{{ $fcfa($vente->total) }}</td>
                            <td class="text-end"><a href="{{ route('ventes.show', $vente) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">{{ __('Aucun achat ce mois-ci.') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte p-3 h-100">
            <h2 class="h6 text-uppercase text-muted px-2 pt-2">{{ __('Paiements reçus') }}</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Mode') }}</th><th class="text-end">{{ __('Montant') }}</th></tr></thead>
                    <tbody>
                    @forelse ($paiements as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement->format('d/m/Y H:i') }}</td>
                            <td>{{ __($modes[$paiement->mode_paiement] ?? $paiement->mode_paiement) }}</td>
                            <td class="text-end">{{ $fcfa($paiement->montant) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">{{ __('Aucun paiement.') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="carte p-3">
    <h2 class="h6 text-uppercase text-muted px-2 pt-2">{{ __('Tous les achats') }}</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Type') }}</th><th class="text-end">{{ __('Total') }}</th><th></th></tr></thead>
            <tbody>
            @forelse ($ventes as $vente)
                <tr>
                    <td>{{ $vente->date_vente->format('d/m/Y H:i') }}</td>
                    <td><span class="badge {{ $vente->type_paiement === 'credit' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $vente->type_paiement === 'credit' ? __('À crédit') : __('Comptant') }}</span></td>
                    <td class="text-end">{{ $fcfa($vente->total) }}</td>
                    <td class="text-end"><a href="{{ route('ventes.show', $vente) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-3">{{ __('Aucun achat.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection