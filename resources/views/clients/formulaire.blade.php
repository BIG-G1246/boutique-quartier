@extends('layouts.app')

@section('titre', $client->exists ? __('Modifier le client') : __('Nouveau client'))

@section('contenu')
@php($retour = ! $client->exists && old('retour', request('retour')) === 'vente')

<h1 class="h3 mb-3">{{ $client->exists ? __('Modifier le client') : __('Nouveau client') }}</h1>

<form method="POST" enctype="multipart/form-data" class="carte p-4 row g-3" style="max-width: 560px;"
      action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
    @csrf
    @if ($client->exists) @method('PUT') @endif
    @if ($retour) <input type="hidden" name="retour" value="vente"> @endif

    <div class="col-12">
        <label for="nom" class="form-label">{{ __('Nom') }}</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $client->nom) }}" maxlength="100"
               class="form-control @error('nom') is-invalid @enderror" required autofocus>
        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="telephone" class="form-label">{{ __('Téléphone') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $client->telephone) }}"
               class="form-control @error('telephone') is-invalid @enderror">
        @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="photo" class="form-label">{{ __('Photo') }} <span class="text-muted small">{{ __('(JPG, PNG ou WebP, 2 Mo maximum)') }}</span></label>
        @if ($client->photo)
            <div class="mb-2">
                <img src="{{ asset('photos/clients/' . $client->photo) }}" alt="" class="rounded-circle" style="width:64px;height:64px;object-fit:cover">
                <span class="text-muted small ms-2">{{ __('Photo actuelle (en choisir une autre la remplace)') }}</span>
            </div>
        @endif
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('photo') is-invalid @enderror">
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 d-flex flex-wrap gap-2">
        <button class="btn btn-primary px-4">
            <i class="bi bi-check-lg me-1"></i>{{ $retour ? __('Enregistrer et revenir à la vente') : __('Enregistrer') }}
        </button>
        <a class="btn btn-outline-secondary"
           href="{{ $retour ? route('ventes.create') : ($client->exists ? route('clients.show', $client) : route('clients.index')) }}">
            @if ($retour) <i class="bi bi-arrow-left me-1"></i> @endif{{ $retour ? __('Retour à la vente') : __('Annuler') }}
        </a>
    </div>
</form>
@endsection