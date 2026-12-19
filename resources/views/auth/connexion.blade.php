@extends('layouts.public')

@section('titre', __('Connexion'))

@section('contenu')
<div class="auth-fond py-5">
    <div class="container d-flex justify-content-center">
        <div class="w-100" style="max-width: 430px;">
            <div class="text-center mb-4">
                <div class="mb-3">@include('partials.logo', ['taille' => 76])</div>
                <h1 class="h3 fw-bold">{{ config('app.name') }}</h1>
                <p class="text-muted">{{ __('Connectez-vous pour gérer votre boutique') }}</p>
            </div>
            <div class="carte p-4">
                <form method="POST" action="{{ url('/connexion') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Adresse e-mail') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">{{ __('Mot de passe') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Se connecter') }}</button>
                </form>
            </div>
            <p class="text-center mt-3 mb-0">
                <a class="text-decoration-none small" href="{{ route('accueil') }}"><i class="bi bi-arrow-left"></i> {{ __("Retour à l'accueil") }}</a>
            </p>
        </div>
    </div>
</div>
@endsection