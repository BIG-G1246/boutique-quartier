@extends('layouts.app')

@section('titre', __('Mon compte'))

@section('contenu')
<h1 class="h3 mb-1">{{ __('Mon compte') }}</h1>
<p class="text-muted mb-4">{{ $utilisateur->name }}, {{ $utilisateur->email }}</p>

<form method="POST" action="{{ route('compte.update') }}" class="carte p-4 row g-3" style="max-width: 560px">
    @csrf @method('PUT')
    <h2 class="h6 mb-0">{{ __('Changer mon mot de passe') }}</h2>
    @foreach ([['actuel', 'Mot de passe actuel', 'current-password'], ['password', 'Nouveau mot de passe', 'new-password'], ['password_confirmation', 'Nouveau mot de passe, encore une fois', 'new-password']] as [$champ, $libelle, $auto])
        <div class="col-12">
            <label for="{{ $champ }}" class="form-label">{{ __($libelle) }}</label>
            <input type="password" id="{{ $champ }}" name="{{ $champ }}" autocomplete="{{ $auto }}" maxlength="72" @if ($champ !== 'actuel') minlength="8" @endif class="form-control @error($champ) is-invalid @enderror" required>
            @error($champ) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach
    <p class="text-muted small mb-0">{{ __('Vos autres appareils devront se reconnecter.') }}</p>
    <div class="col-12"><button class="btn btn-primary px-4">{{ __('Changer le mot de passe') }}</button></div>
</form>
@endsection
