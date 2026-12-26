{{-- Montré par public/js/app.js tant que la personne n'a pas choisi. Inutile sur la boutique installée sur un PC. --}}
@unless (config('boutique.pc'))
<div id="bandeau-cookies" class="bandeau-cookies" role="region" aria-label="{{ __('Cookies') }}" hidden>
    <p class="mb-0">{{ __('Ce site garde le nécessaire pour vous connecter et vendre hors ligne. Voulez-vous aussi qu\'il retienne vos préférences d\'affichage ? Aucune publicité, aucun pistage.') }}
        <a href="{{ route('confidentialite') }}#cookies">{{ __('En savoir plus') }}</a></p>
    <div class="d-flex gap-2 flex-shrink-0">
        <button type="button" class="btn btn-outline-primary" data-cookies="refuse">{{ __('Refuser') }}</button>
        <button type="button" class="btn btn-primary" data-cookies="accepte">{{ __('Accepter') }}</button>
    </div>
</div>
@endunless
