@extends('layouts.app')

@section('titre', __('Stock de :produit', ['produit' => $produit->nom]))

@section('contenu')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ __('Stock de :produit', ['produit' => $produit->nom]) }}</h1>
        <div>{{ __('Stock actuel') }} : <strong class="{{ $produit->stockBas() ? 'text-danger' : 'text-success' }}">{{ $produit->stock }}</strong>
            <span class="text-muted">· {{ __("Seuil d'alerte") }} : {{ $produit->seuil_alerte }}</span></div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('produits.index') }}"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour aux produits') }}</a>
</div>

@php($choix = old('type', 'entree'))
<form method="POST" action="{{ route('stock.store', $produit) }}" class="carte p-4 mb-3">
    @csrf
    <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Enregistrer un mouvement') }}</h2>

    <div class="d-flex flex-wrap gap-2 mb-2">
        @foreach (['entree' => 'success', 'perte' => 'danger', 'inventaire' => 'warning'] as $cle => $couleur)
            <input type="radio" class="btn-check" name="type" id="type_{{ $cle }}" value="{{ $cle }}" @checked($choix === $cle)>
            <label class="btn btn-outline-{{ $couleur }}" for="type_{{ $cle }}">{{ __($types[$cle]) }}</label>
        @endforeach
    </div>
    <p class="text-muted small" id="explication"></p>

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <label for="quantite" class="form-label" id="libelle-quantite">{{ __('Quantité') }}</label>
            <input type="number" id="quantite" name="quantite" min="0" step="1" value="{{ old('quantite') }}"
                   class="form-control @error('quantite') is-invalid @enderror" required>
            @error('quantite') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-3 champ-entree">
            <label for="prix_achat" class="form-label">{{ __("Prix d'achat (FCFA)") }}</label>
            <input type="number" id="prix_achat" name="prix_achat" min="0" step="1" value="{{ old('prix_achat', $produit->prix_achat) }}"
                   class="form-control @error('prix_achat') is-invalid @enderror">
            @error('prix_achat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 champ-entree">
            <label for="fournisseur_id" class="form-label">{{ __('Fournisseur') }}</label>
            <select id="fournisseur_id" name="fournisseur_id" class="form-select @error('fournisseur_id') is-invalid @enderror">
                <option value="">{{ __('— Aucun fournisseur —') }}</option>
                @foreach ($fournisseurs as $f)
                    <option value="{{ $f->id }}" @selected((int) old('fournisseur_id', $produit->fournisseur_id) === $f->id)>{{ $f->nom }}</option>
                @endforeach
            </select>
            @error('fournisseur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-9">
            <label for="note" class="form-label">{{ __('Note') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
            <input type="text" id="note" name="note" maxlength="255" value="{{ old('note') }}" class="form-control @error('note') is-invalid @enderror">
            @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3 d-grid align-items-end"><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ __('Enregistrer') }}</button></div>
    </div>
</form>

<div class="carte p-3">
    <h2 class="h6 text-uppercase text-muted px-2 pt-2">{{ __('Historique du stock') }}</h2>
    @include('stock.tableau', ['avecProduit' => false])
</div>

@php($textes = [
    'entree'     => [__('Quantité reçue'), __("Produits livrés par le fournisseur : la quantité s'ajoute au stock.")],
    'perte'      => [__('Quantité perdue'), __('Produits cassés, périmés ou volés : la quantité est retirée du stock.')],
    'inventaire' => [__('Quantité comptée'), __('Vous avez compté les produits : le stock prend cette quantité.')],
])
<script>
    const textes = @json($textes);
    function majMouvement() {
        const type = document.querySelector('input[name=type]:checked').value;
        document.getElementById('libelle-quantite').textContent = textes[type][0];
        document.getElementById('explication').textContent = textes[type][1];
        document.getElementById('quantite').min = type === 'inventaire' ? 0 : 1;
        document.querySelectorAll('.champ-entree').forEach(c => c.classList.toggle('d-none', type !== 'entree'));
    }
    document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', majMouvement));
    majMouvement();
</script>
@endsection
