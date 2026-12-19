<div class="container py-5 text-center">
    <div class="display-3 fw-bold text-primary">{{ $code }}</div>
    <h1 class="h4">{{ $titre }}</h1>
    <p class="text-muted">{{ $texte }}</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">{{ __("Retour à l'accueil") }}</a>
</div>