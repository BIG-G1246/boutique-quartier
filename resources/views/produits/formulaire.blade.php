@extends('layouts.app')

@section('titre', $produit->exists ? __('Modifier un produit') : __('Ajouter un produit'))

@section('contenu')
<h1 class="h3 mb-4">{{ $produit->exists ? __('Modifier un produit') : __('Ajouter un produit') }}</h1>

<form method="POST"
      action="{{ $produit->exists ? route('produits.update', $produit) : route('produits.store') }}"
      enctype="multipart/form-data" class="carte p-4 row g-3" style="max-width: 720px;">
    @csrf
    @if ($produit->exists) @method('PUT') @endif

    <div class="col-12">
        <label for="nom" class="form-label">{{ __('Nom du produit') }}</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $produit->nom) }}"
               class="form-control @error('nom') is-invalid @enderror" maxlength="100" required>
        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="categorie" class="form-label">{{ __('Catégorie') }}</label>
        <select id="categorie" name="categorie" class="form-select @error('categorie') is-invalid @enderror" required>
            <option value="">{{ __('— Choisir —') }}</option>
            @foreach ($categories as $cle => $libelle)
                <option value="{{ $cle }}" @selected(old('categorie', $produit->categorie) === $cle)>{{ __($libelle) }}</option>
            @endforeach
        </select>
        @error('categorie') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="prix_achat" class="form-label">{{ __("Prix d'achat (FCFA)") }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <input type="number" id="prix_achat" name="prix_achat" min="0" step="1"
               value="{{ old('prix_achat', $produit->prix_achat) }}"
               class="form-control @error('prix_achat') is-invalid @enderror">
        <div class="form-text">{{ __('Ce que vous payez au fournisseur pour une unité. Il sert à calculer le bénéfice.') }}</div>
        @error('prix_achat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if (($ventesSansCout ?? 0) > 0)
            <div class="form-check mt-2">
                <input type="checkbox" class="form-check-input" id="completer_ventes" name="completer_ventes" value="1" @checked(old('completer_ventes'))>
                <label class="form-check-label small" for="completer_ventes">{{ __("Compléter aussi les anciennes ventes sans prix d'achat (:count)", ['count' => $ventesSansCout]) }}</label>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="prix_vente" class="form-label">{{ __('Prix de vente (FCFA)') }}</label>
        <input type="number" id="prix_vente" name="prix_vente" min="0" step="1"
               value="{{ old('prix_vente', $produit->prix_vente) }}"
               class="form-control @error('prix_vente') is-invalid @enderror" required>
        @error('prix_vente') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if ($produit->exists)
    <div class="col-md-6">
        <div class="form-label">{{ __('Quantité en stock') }}</div>
        <div class="form-control-plaintext fw-semibold py-0">{{ $produit->stock }}</div>
        <div class="form-text">{{ __('Pour changer le stock, utilisez') }} <a href="{{ route('stock.show', $produit) }}">{{ __('la page Stock') }}</a>.</div>
    </div>
    @else
    <div class="col-md-6">
        <label for="stock" class="form-label">{{ __('Quantité en stock') }}</label>
        <input type="number" id="stock" name="stock" min="0" step="1"
               value="{{ old('stock', $produit->stock) }}"
               class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endif

    <div class="col-md-6">
        <label for="seuil_alerte" class="form-label">{{ __("Seuil d'alerte") }}</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" step="1"
               value="{{ old('seuil_alerte', $produit->seuil_alerte) }}"
               class="form-control @error('seuil_alerte') is-invalid @enderror" required>
        <div class="form-text">{{ __("« Stock bas » s'affiche quand la quantité atteint ce seuil.") }}</div>
        @error('seuil_alerte') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="fournisseur_id" class="form-label">{{ __('Fournisseur') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <select id="fournisseur_id" name="fournisseur_id" class="form-select @error('fournisseur_id') is-invalid @enderror">
            <option value="">{{ __('— Aucun fournisseur —') }}</option>
            @foreach ($fournisseurs as $f)
                <option value="{{ $f->id }}" @selected((int) old('fournisseur_id', $produit->fournisseur_id) === $f->id)>{{ $f->nom }}</option>
            @endforeach
        </select>
        @error('fournisseur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="photo" class="form-label">{{ __('Photo') }} <span class="text-muted small">{{ __('(JPG, PNG ou WebP, 2 Mo maximum)') }}</span></label>
        @if ($produit->photo)
            <div class="mb-2">
                <img src="{{ asset('photos/produits/' . $produit->photo) }}" alt="" class="rounded" style="width:72px;height:72px;object-fit:cover">
                <span class="text-muted small ms-2">{{ __('Photo actuelle (en choisir une autre la remplace)') }}</span>
            </div>
        @endif
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('photo') is-invalid @enderror">
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 d-flex gap-2 pt-2">
        <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ __('Enregistrer') }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('produits.index') }}">{{ __('Annuler') }}</a>
    </div>
</form>
@endsection