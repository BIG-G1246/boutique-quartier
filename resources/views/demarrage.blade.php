<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Premier démarrage') }}</title>
    @include('partials.assets')
</head>
<body>
@php
    $depart = old('depart', 'vide');
    $choix = [
        'vide'    => ['bi-shop', 'Commencer une nouvelle boutique', 'Vous ajoutez vos produits vous-même.'],
        'exemple' => ['bi-basket', 'Essayer avec des produits d\'exemple', '23 produits et 4 clients pour découvrir l\'application.'],
        'xampp'   => ['bi-arrow-repeat', 'Reprendre ma boutique de XAMPP', 'Vos produits, clients, ventes et dettes sont copiés. L\'ancienne boutique ne change pas.'],
    ];
@endphp
<main class="container py-5" style="max-width: 680px">
    <div class="text-center mb-4">
        <div class="mb-3">@include('partials.logo', ['taille' => 76])</div>
        <h1 class="h3 fw-bold">{{ __('Bienvenue dans votre boutique') }}</h1>
        <p class="text-muted mb-0">{{ __('Une seule étape avant de commencer.') }}</p>
    </div>

    <form method="POST" action="{{ route('demarrage') }}" class="carte p-4 p-sm-5" id="demarrage">
        @csrf
        <fieldset class="mb-4">
            <legend class="h6 mb-3">{{ __('Comment voulez-vous commencer ?') }}</legend>
            @foreach ($choix as $valeur => [$icone, $titre, $detail])
                <label class="d-flex align-items-start gap-3 py-2" for="depart-{{ $valeur }}">
                    <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="depart" id="depart-{{ $valeur }}" value="{{ $valeur }}" @checked($depart === $valeur)>
                    <span><i class="bi {{ $icone }} text-primary me-2"></i><strong>{{ __($titre) }}</strong><br><span class="text-muted small">{{ __($detail) }}</span></span>
                </label>
            @endforeach
        </fieldset>

        <fieldset class="row g-3" data-pour="vide exemple">
            @foreach ([
                ['boutique', 'Nom de la boutique', 'text', 'organization', 60],
                ['name', 'Votre nom', 'text', 'name', 100],
                ['email', 'Adresse e-mail', 'email', 'username', 255],
                ['password', 'Mot de passe (8 caractères au moins)', 'password', 'new-password', 72],
                ['password_confirmation', 'Mot de passe, encore une fois', 'password', 'new-password', 72],
            ] as [$champ, $libelle, $type, $auto, $max])
                <div class="{{ $type === 'password' ? 'col-sm-6' : 'col-12' }}">
                    <label for="{{ $champ }}" class="form-label">{{ __($libelle) }}</label>
                    <input type="{{ $type }}" id="{{ $champ }}" name="{{ $champ }}" maxlength="{{ $max }}" autocomplete="{{ $auto }}" required
                           value="{{ $type === 'password' ? '' : old($champ) }}" class="form-control @error($champ) is-invalid @enderror">
                    @error($champ) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
            <p class="text-muted small mb-0">{{ __("Notez bien ce mot de passe : il ouvre le compte du gérant.") }}</p>
        </fieldset>

        <fieldset class="row g-3" data-pour="xampp">
            <p class="mb-0">{{ __("Ouvrez XAMPP et démarrez MySQL. Vous garderez le même e-mail et le même mot de passe.") }}</p>
            <div class="col-sm-6">
                <label for="base" class="form-label">{{ __('Nom de la base') }}</label>
                <input type="text" id="base" name="base" value="{{ old('base', 'boutique') }}" maxlength="64" required class="form-control @error('base') is-invalid @enderror">
                @error('base') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-6">
                <label for="mdp_mysql" class="form-label">{{ __('Mot de passe MySQL') }} <span class="text-muted small">{{ __('(souvent vide)') }}</span></label>
                <input type="password" id="mdp_mysql" name="mdp_mysql" maxlength="100" autocomplete="off" class="form-control">
            </div>
            <div class="col-12">
                <label for="ancien_dossier" class="form-label">{{ __("Dossier de l'ancien projet, pour reprendre les photos") }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
                <input type="text" id="ancien_dossier" name="ancien_dossier" value="{{ old('ancien_dossier') }}" maxlength="255" placeholder="C:\xampp\htdocs\boutique-quartier" class="form-control @error('ancien_dossier') is-invalid @enderror">
                @error('ancien_dossier') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </fieldset>

        <button class="btn btn-primary btn-lg w-100 mt-4">{{ __('Ouvrir ma boutique') }}</button>
    </form>
    <div class="text-center mt-3">@include('partials.langue')</div>
</main>
<script>
    // Seuls les champs du choix fait sont montrés et envoyés
    const formulaire = document.getElementById('demarrage');
    const montrer = () => formulaire.querySelectorAll('[data-pour]').forEach(bloc => {
        bloc.hidden = bloc.disabled = !bloc.dataset.pour.split(' ').includes(formulaire.elements.depart.value);
    });
    formulaire.addEventListener('change', montrer);
    formulaire.addEventListener('submit', () => { formulaire.querySelector('button.btn-lg').disabled = true; });
    montrer();
</script>
</body>
</html>
