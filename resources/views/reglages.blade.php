@extends('layouts.app')

@section('titre', __('Ma boutique'))

@section('contenu')
<h1 class="h3 mb-1">{{ __('Ma boutique') }}</h1>
<p class="text-muted mb-4">{{ __("Ces informations apparaissent sur les tickets et sur la page d'accueil.") }}</p>

<form method="POST" action="{{ route('reglages.update') }}" class="carte p-4 row g-3" style="max-width: 640px">
    @csrf @method('PUT')
    @foreach ([
        ['nom', 'Nom de la boutique', '', 60],
        ['adresse', 'Adresse', 'Exemple : 12 avenue de la Paix, Brazzaville', 120],
        ['telephone', 'Téléphone', 'Exemple : 06 123 45 67', 20],
        ['horaires', 'Horaires', 'Exemple : tous les jours, de 7 h à 21 h', 120],
        ['message', 'Message en bas du ticket', 'Merci et à bientôt !', 120],
    ] as [$champ, $libelle, $exemple, $max])
        <div class="col-12">
            <label for="{{ $champ }}" class="form-label">{{ __($libelle) }} @if ($champ !== 'nom') <span class="text-muted small">{{ __('(facultatif)') }}</span> @endif</label>
            <input type="text" id="{{ $champ }}" name="{{ $champ }}" value="{{ old($champ, $valeurs[$champ]) }}" maxlength="{{ $max }}"
                   placeholder="{{ $exemple ? __($exemple) : '' }}" class="form-control @error($champ) is-invalid @enderror" @required($champ === 'nom')>
            @error($champ) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach
    <div class="col-12"><button class="btn btn-primary px-4">{{ __('Enregistrer') }}</button></div>
</form>

@if (config('boutique.pc') && in_array(request()->ip(), ['127.0.0.1', '::1'], true))
<form method="POST" action="{{ route('reglages.photos') }}" class="carte p-4 row g-3 mt-4" style="max-width: 640px" onsubmit="this.querySelector('button').disabled = true">
    @csrf
    <div class="col-12">
        <h2 class="h5 mb-1">{{ __('Retrouver mes photos') }}</h2>
        <p class="text-muted mb-0">{{ __("Reprend les photos de l'ancienne boutique. Démarrez MySQL dans XAMPP avant. La recherche peut durer quelques minutes.") }}</p>
    </div>
    <div class="col-12">
        <label for="dossier" class="form-label">{{ __("Dossier de l'ancien projet") }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
        <input type="text" id="dossier" name="dossier" value="{{ old('dossier') }}" maxlength="255" class="form-control @error('dossier') is-invalid @enderror" placeholder="C:\xampp\htdocs\boutique-quartier">
        @error('dossier') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">{{ __("Sans adresse, la recherche se fait dans XAMPP, le Bureau, Documents et Téléchargements.") }}</div>
    </div>
    <div class="col-sm-6">
        <label for="base" class="form-label">{{ __('Nom de la base') }}</label>
        <input type="text" id="base" name="base" value="{{ old('base', 'boutique') }}" maxlength="64" required class="form-control @error('base') is-invalid @enderror">
        @error('base') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6">
        <label for="mdp_mysql" class="form-label">{{ __('Mot de passe MySQL') }} <span class="text-muted small">{{ __('(souvent vide)') }}</span></label>
        <input type="password" id="mdp_mysql" name="mdp_mysql" maxlength="100" autocomplete="off" class="form-control">
    </div>
    <div class="col-12"><button class="btn btn-outline-primary px-4"><i class="bi bi-images me-1"></i>{{ __('Chercher les photos') }}</button></div>
</form>
@endif
@endsection
