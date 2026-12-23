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
@endsection
