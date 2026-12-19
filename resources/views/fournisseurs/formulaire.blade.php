@extends('layouts.app')

@section('titre', $fournisseur->exists ? __('Modifier le fournisseur') : __('Nouveau fournisseur'))

@section('contenu')
@php($joursCoches = old('jours', $fournisseur->jours ?? []))
<h1 class="h3 mb-3">{{ $fournisseur->exists ? __('Modifier le fournisseur') : __('Nouveau fournisseur') }}</h1>

<form method="POST" class="carte p-4 row g-3" style="max-width: 720px;"
      action="{{ $fournisseur->exists ? route('fournisseurs.update', $fournisseur) : route('fournisseurs.store') }}">
    @csrf
    @if ($fournisseur->exists) @method('PUT') @endif

    <div class="col-md-6">
        <label for="nom" class="form-label">{{ __('Nom du fournisseur') }}</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $fournisseur->nom) }}" maxlength="100"
               class="form-control @error('nom') is-invalid @enderror" required autofocus>
        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="contact" class="form-label">{{ __('Personne à contacter') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <input type="text" id="contact" name="contact" value="{{ old('contact', $fournisseur->contact) }}" maxlength="100"
               class="form-control @error('contact') is-invalid @enderror">
        @error('contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="telephone" class="form-label">{{ __('Téléphone') }}</label>
        <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $fournisseur->telephone) }}"
               class="form-control @error('telephone') is-invalid @enderror" required>
        @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="adresse" class="form-label">{{ __('Adresse') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <input type="text" id="adresse" name="adresse" value="{{ old('adresse', $fournisseur->adresse) }}" maxlength="255"
               class="form-control @error('adresse') is-invalid @enderror">
        @error('adresse') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="heure_ouverture" class="form-label">{{ __("Heure d'ouverture") }}</label>
        <input type="time" id="heure_ouverture" name="heure_ouverture"
               value="{{ old('heure_ouverture', $fournisseur->heure_ouverture ? substr($fournisseur->heure_ouverture, 0, 5) : '') }}"
               class="form-control @error('heure_ouverture') is-invalid @enderror">
        @error('heure_ouverture') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="heure_fermeture" class="form-label">{{ __('Heure de fermeture') }}</label>
        <input type="time" id="heure_fermeture" name="heure_fermeture"
               value="{{ old('heure_fermeture', $fournisseur->heure_fermeture ? substr($fournisseur->heure_fermeture, 0, 5) : '') }}"
               class="form-control @error('heure_fermeture') is-invalid @enderror">
        @error('heure_fermeture') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">{{ __("Jours d'ouverture") }}</label>
        <div class="d-flex flex-wrap gap-3">
            @foreach (\App\Models\Fournisseur::JOURS as $cle => $libelle)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jours[]" id="jour-{{ $cle }}" value="{{ $cle }}" @checked(in_array($cle, $joursCoches, true))>
                    <label class="form-check-label" for="jour-{{ $cle }}">{{ __($libelle) }}</label>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-12">
        <label for="notes" class="form-label">{{ __('Notes') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <textarea id="notes" name="notes" rows="3" maxlength="1000" class="form-control @error('notes') is-invalid @enderror"
                  placeholder="{{ __('Délai de livraison, conditions de paiement, remarques…') }}">{{ old('notes', $fournisseur->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ __('Enregistrer') }}</button>
        <a class="btn btn-outline-secondary" href="{{ $fournisseur->exists ? route('fournisseurs.show', $fournisseur) : route('fournisseurs.index') }}">{{ __('Annuler') }}</a>
    </div>
</form>
@endsection