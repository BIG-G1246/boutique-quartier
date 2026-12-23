@extends('layouts.app')

@section('titre', $membre->exists ? __('Modifier le compte') : __('Ajouter une personne'))

@section('contenu')
@php
    $moi = $membre->is(auth()->user());
@endphp
<h1 class="h3 mb-4">{{ $membre->exists ? __('Modifier le compte') : __('Ajouter une personne') }}</h1>

<form method="POST" class="carte p-4 row g-3" style="max-width: 560px" autocomplete="off"
      action="{{ $membre->exists ? route('equipe.update', $membre) : route('equipe.store') }}">
    @csrf
    @if ($membre->exists) @method('PUT') @endif

    <div class="col-12">
        <label for="name" class="form-label">{{ __('Nom') }}</label>
        <input type="text" id="name" name="name" value="{{ old('name', $membre->name) }}" maxlength="100" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="email" class="form-label">{{ __('E-mail') }}</label>
        <input type="email" id="email" name="email" value="{{ old('email', $membre->email) }}" class="form-control @error('email') is-invalid @enderror" required>
        <div class="form-text">{{ __('Il sert à se connecter.') }}</div>
        @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="role" class="form-label">{{ __('Rôle') }}</label>
        <select id="role" name="role" class="form-select" @if ($moi) disabled @endif>
            <option value="vendeur" @selected(old('role', $membre->role) === 'vendeur')>{{ __('Vendeur : ventes, clients et paiements') }}</option>
            <option value="gerant" @selected(old('role', $membre->role) === 'gerant')>{{ __('Gérant : accès complet') }}</option>
        </select>
        @if ($moi) <input type="hidden" name="role" value="{{ $membre->role }}"> @endif
    </div>
    <div class="col-12">
        <label for="password" class="form-label">{{ $membre->exists ? __('Nouveau mot de passe') : __('Mot de passe') }}
            @if ($membre->exists) <span class="text-muted small">{{ __('(vide : il ne change pas)') }}</span> @endif</label>
        <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" @required(! $membre->exists)>
        <div class="form-text">{{ __('8 caractères au minimum.') }}</div>
        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    @if ($membre->exists && ! $moi)
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="actif" name="actif" value="1" @checked($errors->any() ? old('actif') : $membre->actif)>
                <label class="form-check-label" for="actif">{{ __('Peut se connecter') }}</label>
            </div>
            <div class="form-text">{{ __("Si la personne ne travaille plus ici, retirez l'accès. Ses anciennes ventes restent dans l'historique.") }}</div>
        </div>
    @endif
    <div class="col-12 d-flex flex-wrap gap-2">
        <button class="btn btn-primary px-4">{{ __('Enregistrer') }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('equipe.index') }}">{{ __('Annuler') }}</a>
    </div>
</form>
@endsection
