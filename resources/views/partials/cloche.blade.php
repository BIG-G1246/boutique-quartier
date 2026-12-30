{{-- Affichée deux fois (barre du téléphone et haut de page sur PC). La liste est remplie par js/app.js. --}}
@php($version = auth()->user()->can('gerer') && \App\Services\Alertes::surPc(request()) ? \App\Services\Alertes::nouvelleVersion() : null)
<div class="cloche dropdown">
    <button type="button" class="cloche-bouton" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="{{ __('Notifications') }}" title="{{ __('Notifications') }}">
        <i class="bi bi-bell"></i><span class="cloche-nombre" hidden></span>
    </button>
    <div class="dropdown-menu dropdown-menu-end cloche-panneau">
        <p class="h6 mb-3">{{ __('Notifications') }}</p>
        @if ($version)
            <div class="cloche-version">
                <strong class="d-block">{{ __('Nouvelle version disponible') }} ({{ $version }})</strong>
                <span class="small d-block mb-2">{{ __('Téléchargez le fichier, arrêtez la boutique, puis ouvrez-le. Vos données restent.') }}</span>
                <a class="btn btn-sm btn-primary" href="{{ config('boutique.setup') }}"><i class="bi bi-download me-1"></i>{{ __('Télécharger') }}</a>
            </div>
        @endif
        <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-3 cloche-activer" hidden><i class="bi bi-bell me-1"></i>{{ __('Activer les notifications') }}</button>
        <p class="small text-muted cloche-bloquee" hidden>{{ __('Les notifications sont bloquées. Autorisez-les dans les réglages du navigateur.') }}</p>
        <div class="cloche-liste"></div>
        <p class="text-muted mb-0 cloche-vide" hidden>{{ __('Tout est en ordre.') }}</p>
    </div>
</div>
