@extends('layouts.app')

@section('titre', __('Produits archivés'))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ __('Produits archivés') }}</h1>
        <div class="text-muted">{{ __(':count produit(s)', ['count' => $produits->count()]) }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('produits.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour aux produits') }}</a>
</div>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('Produit') }}</th>
                    <th>{{ __('Catégorie') }}</th>
                    <th class="text-end">{{ __('Prix') }}</th>
                    <th class="text-end">{{ __('Stock') }}</th>
                    <th>{{ __('Archivé le') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produits as $produit)
                    <tr>
                        <td class="fw-semibold">{{ $produit->nom }}</td>
                        <td>{{ __($categories[$produit->categorie] ?? $produit->categorie) }}</td>
                        <td class="text-end">{{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA</td>
                        <td class="text-end">{{ $produit->stock }}</td>
                        <td>{{ $produit->updated_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('produits.restaurer', $produit) }}" class="d-inline"
                                  data-confirm="{{ __('Restaurer ce produit ? Il réapparaîtra dans la liste et pourra être vendu à nouveau.') }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('Restaurer') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">{{ __('Aucun produit archivé.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection