@extends('layouts.app')

@section('titre', __('Équipe'))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ __('Équipe') }}</h1>
        <div class="text-muted">{{ __('Chaque personne a son compte : vous savez qui a fait chaque vente.') }}</div>
    </div>
    <a class="btn btn-primary" href="{{ route('equipe.create') }}"><i class="bi bi-person-plus me-2"></i>{{ __('Ajouter une personne') }}</a>
</div>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Nom') }}</th><th>{{ __('E-mail') }}</th><th>{{ __('Rôle') }}</th><th>{{ __('État') }}</th><th></th></tr></thead>
            <tbody>
            @foreach ($membres as $m)
                <tr>
                    <td class="fw-semibold">{{ $m->name }}</td>
                    <td class="text-break">{{ $m->email }}</td>
                    <td>{{ $m->role === 'gerant' ? __('Gérant') : __('Vendeur') }}</td>
                    <td><span class="badge {{ $m->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $m->actif ? __('Actif') : __('Désactivé') }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('equipe.edit', $m) }}"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
