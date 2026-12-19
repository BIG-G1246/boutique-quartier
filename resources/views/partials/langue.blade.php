<div class="btn-group btn-group-sm" role="group" aria-label="{{ __('Langue') }}">
    <a href="{{ route('langue', 'fr') }}" class="btn {{ app()->getLocale() === 'fr' ? 'btn-light' : 'btn-outline-light' }}">Français</a>
    <a href="{{ route('langue', 'ln') }}" class="btn {{ app()->getLocale() === 'ln' ? 'btn-light' : 'btn-outline-light' }}">Lingála</a>
</div>