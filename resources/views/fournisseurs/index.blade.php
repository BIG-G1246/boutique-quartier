@extends('layouts.app')

@section('titre', __('Fournisseurs'))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ __('Fournisseurs') }}</h1>
        <div class="text-muted">{{ __(':count fournisseur(s)', ['count' => $fournisseurs->count()]) }}</div>
    </div>
    <a class="btn btn-primary" href="{{ route('fournisseurs.create') }}"><i class="bi bi-plus-lg me-1"></i>{{ __('Nouveau fournisseur') }}</a>
</div>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('Fournisseur') }}</th><th>{{ __('Contact') }}</th><th>{{ __('Horaires') }}</th>
                    <th class="text-end">{{ __('Produits fournis') }}</th><th>{{ __('À réapprovisionner') }}</th><th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($fournisseurs as $f)
                @php($ouvert = $f->ouvertMaintenant())
                <tr>
                    <td class="fw-semibold">{{ $f->nom }}</td>
                    <td>
                        {{ $f->contact ?? '—' }}<br>
                        <a class="small text-decoration-none" href="tel:{{ preg_replace('/\s+/', '', $f->telephone) }}"><i class="bi bi-telephone me-1"></i>{{ $f->telephone }}</a>
                    </td>
                    <td>
                        @if ($f->heure_ouverture && $f->heure_fermeture)
                            {{ substr($f->heure_ouverture, 0, 5) }} – {{ substr($f->heure_fermeture, 0, 5) }}
                            @if ($ouvert === true) <span class="badge text-bg-success ms-1">{{ __('Ouvert') }}</span>
                            @elseif ($ouvert === false) <span class="badge text-bg-secondary ms-1">{{ __('Fermé') }}</span> @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end">{{ $f->produits_count }}</td>
                    <td>
                        @if ($f->a_reapprovisionner > 0)
                            <span class="badge text-bg-danger">{{ $f->a_reapprovisionner }}</span>
                        @else
                            <span class="badge text-bg-success">0</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('fournisseurs.show', $f) }}"><i class="bi bi-eye"></i> {{ __('Voir') }}</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('fournisseurs.edit', $f) }}"><i class="bi bi-pencil"></i> {{ __('Modifier') }}</a>
                        <form method="POST" action="{{ route('fournisseurs.destroy', $f) }}" class="d-inline"
                              data-confirm="{{ __('Supprimer ce fournisseur ? Ses produits resteront dans la liste, sans fournisseur.') }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('Supprimer') }}"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('Aucun fournisseur.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection