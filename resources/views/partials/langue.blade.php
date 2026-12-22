<div class="langues" role="group" aria-label="{{ __('Langue') }}">
    <a href="{{ route('langue', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">Français</a>
    <a href="{{ route('langue', 'ln') }}" class="{{ app()->getLocale() === 'ln' ? 'active' : '' }}">Lingála</a>
</div>
