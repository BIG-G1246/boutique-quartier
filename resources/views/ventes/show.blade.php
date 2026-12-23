@extends('layouts.app')

@section('titre', __('Vente n° :id', ['id' => $vente->id]))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-0">{{ __('Vente n° :id', ['id' => $vente->id]) }}</h1>
        <div class="text-muted">{{ $vente->date_vente->format('d/m/Y H:i') }} · {{ __('par') }} {{ $vente->user->name }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('ventes.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour') }}</a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#fenetre-ticket"><i class="bi bi-printer me-2"></i>{{ __('Ticket') }}</button>
        @if (auth()->user()->can('gerer') && ! $vente->annulee_le)
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#fenetre-annuler">{{ __('Annuler la vente') }}</button>
        @endif
    </div>
</div>

@if ($vente->annulee_le)
    <div class="alert alert-danger">
        <strong>{{ __('Vente annulée le :date par :nom.', ['date' => $vente->annulee_le->format('d/m/Y H:i'), 'nom' => $vente->annulateur->name ?? '—']) }}</strong>
        {{ __('Motif') }} : {{ $vente->motif_annulation }}
    </div>
@endif
@error('motif') <div class="alert alert-danger">{{ $message }}</div> @enderror

<div class="row g-3">
    <div class="col-lg-8">
        <div class="carte p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-colonnes>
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
                @include('ventes.etat')
                @if ($vente->mode_paiement) <span class="text-muted ms-1">{{ __($modes[$vente->mode_paiement] ?? $vente->mode_paiement) }}</span> @endif
            </div>
            <div class="text-muted small">{{ __('Client') }}</div>
            <div>
                @if ($vente->client)
                    <a href="{{ route('clients.show', $vente->client) }}">{{ $vente->client->nom }}</a>
                @else
                    {{ __('Vente sans client') }}
                @endif
            </div>
            @if (auth()->user()->can('gerer') && ! $vente->annulee_le)
                @php($inconnu = $vente->lignes->contains(fn ($l) => $l->prix_achat === null))
                <div class="text-muted small mt-3">{{ __('Bénéfice') }}</div>
                <div class="fw-semibold">{{ $inconnu ? __("prix d'achat inconnu") : number_format($vente->lignes->sum(fn ($l) => $l->benefice()), 0, ',', ' ') . ' FCFA' }}</div>
            @endif
        </div>
    </div>
</div>

@if (auth()->user()->can('gerer') && ! $vente->annulee_le)
<div class="modal fade" id="fenetre-annuler" tabindex="-1" aria-labelledby="titre-annuler" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('ventes.annuler', $vente) }}" class="modal-content">
            @csrf
            <div class="modal-body p-4">
                <h2 class="h4 fw-bold" id="titre-annuler">{{ __('Annuler la vente') }}</h2>
                <p class="text-muted">{{ __("Les produits reviennent en stock et la vente ne compte plus dans les chiffres. Elle reste visible dans l'historique.") }}
                    @if ($vente->type_paiement === 'comptant') {{ __('Rendez :montant FCFA au client.', ['montant' => number_format($vente->total, 0, ',', ' ')]) }} @endif</p>
                <label for="motif" class="form-label">{{ __('Motif') }}</label>
                <input type="text" id="motif" name="motif" maxlength="255" class="form-control" placeholder="{{ __('Exemple : erreur de quantité') }}" required>
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-danger">{{ __('Annuler la vente') }}</button>
                    <button type="button" class="btn btn-link" data-bs-dismiss="modal">{{ __('Garder la vente') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<div class="modal fade" id="fenetre-ticket" tabindex="-1" aria-labelledby="titre-ticket" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                @if (session('ticket'))
                    <svg class="coche" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="32"/><path d="M20 33l8 8 16-18"/></svg>
                @endif
                <h2 class="h4 fw-bold mb-3" id="titre-ticket">{{ session('ticket') ? __('Vente enregistrée.') : __('Ticket') }}</h2>
                <iframe class="cadre-ticket" src="{{ route('ventes.ticket', $vente) }}" title="{{ __('Ticket') }}"></iframe>
                <div class="d-grid gap-2 mt-3">
                    <button type="button" class="btn btn-primary btn-lg" id="imprimer-ticket"><i class="bi bi-printer me-2"></i>{{ __('Imprimer le ticket') }}</button>
                    @if (session('ticket'))
                        <a class="btn btn-vendre" href="{{ route('ventes.create') }}">{{ __('Nouvelle vente') }}</a>
                    @endif
                    <button type="button" class="btn btn-link" data-bs-dismiss="modal">{{ __('Fermer') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('imprimer-ticket').addEventListener('click', () => {
        const page = document.querySelector('.cadre-ticket').contentWindow;
        page.focus();
        page.print();
    });
    @if (session('ticket'))
        window.addEventListener('load', () => new bootstrap.Modal('#fenetre-ticket').show());
    @endif
</script>
@endsection