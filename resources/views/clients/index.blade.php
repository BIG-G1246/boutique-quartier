@extends('layouts.app')

@section('titre', __('Clients'))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ __('Clients') }}</h1>
        <div class="text-muted">{{ __(':count client(s)', ['count' => $clients->count()]) }} · {{ __('Dettes à recouvrer') }} :
            <strong class="{{ $totalDettes > 0 ? 'text-danger' : '' }}">{{ number_format($totalDettes, 0, ',', ' ') }} FCFA</strong>
        </div>
    </div>
    <a class="btn btn-primary" href="{{ route('clients.create') }}"><i class="bi bi-person-plus me-1"></i>{{ __('Nouveau client') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-6 col-md-5">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="q" value="{{ $recherche }}" class="form-control" placeholder="{{ __('Rechercher un client') }}">
        </div>
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary">{{ __('Rechercher') }}</button></div>
</form>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th></th><th>{{ __('Nom') }}</th><th>{{ __('Téléphone') }}</th><th class="text-end">{{ __('Dette') }}</th><th class="text-end">{{ __('Actions') }}</th></tr></thead>
            <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td style="width:56px">
                        @if ($client->photo)
                            <img src="{{ asset('photos/clients/' . $client->photo) }}" alt="" class="rounded-circle" style="width:44px;height:44px;object-fit:cover">
                        @else
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fw-bold" style="width:44px;height:44px">{{ mb_strtoupper(mb_substr($client->nom, 0, 1)) }}</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $client->nom }}</td>
                    <td>{{ $client->telephone ?? '—' }}</td>
                    <td class="text-end">
                        @if ($client->dette() > 0)
                            <span class="badge text-bg-danger">{{ number_format($client->dette(), 0, ',', ' ') }} FCFA</span>
                        @else
                            <span class="badge text-bg-success">{{ __('À jour') }}</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('clients.show', $client) }}"><i class="bi bi-eye"></i> {{ __('Voir') }}</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('clients.edit', $client) }}"><i class="bi bi-pencil"></i> {{ __('Modifier') }}</a>
                        @can('gerer')
                            @if ($client->ventes_count || $client->paiements_count)
                                <span title="{{ __('Ce client a un historique de ventes ou de paiements : il ne peut pas être supprimé.') }}">
                                    <button class="btn btn-sm btn-outline-danger" disabled><i class="bi bi-trash"></i></button>
                                </span>
                            @else
                                <form method="POST" action="{{ route('clients.destroy', $client) }}" class="d-inline"
                                      data-confirm="{{ __('Supprimer ce client ? Cette action est définitive.') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="{{ __('Supprimer') }}"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('Aucun client.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection