@extends('layouts.app')

@section('titre', $fournisseur->nom)

@section('contenu')
@php($ouvert = $fournisseur->ouvertMaintenant())

<div class="carte p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1 class="h3 mb-1">{{ $fournisseur->nom }}</h1>
            @if ($ouvert === true) <span class="badge text-bg-success">{{ __('Ouvert maintenant') }}</span>
            @elseif ($ouvert === false) <span class="badge text-bg-secondary">{{ __('Fermé actuellement') }}</span> @endif
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('fournisseurs.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour') }}</a>
            <a class="btn btn-primary" href="{{ route('fournisseurs.edit', $fournisseur) }}"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a>
        </div>
    </div>
    <hr>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="text-muted small">{{ __('Contact') }}</div>
            <div class="fw-semibold">{{ $fournisseur->contact ?? '—' }}</div>
            <a class="text-decoration-none" href="tel:{{ preg_replace('/\s+/', '', $fournisseur->telephone) }}"><i class="bi bi-telephone me-1"></i>{{ $fournisseur->telephone }}</a>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">{{ __('Adresse') }}</div>
            <div class="fw-semibold">{{ $fournisseur->adresse ?? '—' }}</div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">{{ __('Horaires') }}</div>
            @if ($fournisseur->heure_ouverture && $fournisseur->heure_fermeture)
                <div class="fw-semibold mb-1">{{ substr($fournisseur->heure_ouverture, 0, 5) }} – {{ substr($fournisseur->heure_fermeture, 0, 5) }}</div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach ($jours as $cle => $libelle)
                        <span class="badge {{ in_array($cle, $fournisseur->jours ?? [], true) ? 'text-bg-primary' : 'text-bg-light text-muted' }}">{{ __($libelle) }}</span>
                    @endforeach
                </div>
            @else
                <div class="text-muted">{{ __('Horaires non renseignés') }}</div>
            @endif
        </div>
        @if ($fournisseur->notes)
            <div class="col-12">
                <div class="text-muted small">{{ __('Notes') }}</div>
                <div style="white-space: pre-line">{{ $fournisseur->notes }}</div>
            </div>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="carte p-3 h-100">
            <h2 class="h6 text-uppercase text-muted px-2 pt-2">{{ __('Produits fournis') }}</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('Produit') }}</th><th class="text-end">{{ __('Prix') }}</th><th class="text-end">{{ __('Stock') }}</th></tr></thead>
                    <tbody>
                    @forelse ($produits as $p)
                        <tr>
                            <td>{{ $p->nom }}</td>
                            <td class="text-end">{{ number_format($p->prix_vente, 0, ',', ' ') }} FCFA</td>
                            <td class="text-end"><span class="badge {{ $p->stockBas() ? 'text-bg-danger' : 'text-bg-success' }}">{{ $p->stock }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">{{ __('Aucun produit rattaché à ce fournisseur.') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('À réapprovisionner') }}</h2>
            @forelse ($aCommander as $p)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $p->nom }}</span><span class="badge text-bg-danger">{{ $p->stock }} / {{ $p->seuil_alerte }}</span>
                </div>
            @empty
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>{{ __('Aucune alerte : tous les stocks sont suffisants.') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection