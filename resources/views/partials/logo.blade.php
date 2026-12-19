@php($t = $taille ?? 40)
@if (is_file(public_path('img/logo.png')))
    <img src="{{ asset('img/logo.png') }}" alt="" style="width:{{ $t }}px;height:{{ $t }}px;object-fit:contain;border-radius:20%;flex-shrink:0">
@else
    <span class="logo-boutique" style="width:{{ $t }}px;height:{{ $t }}px">
        <svg viewBox="0 0 40 40" width="100%" height="100%" aria-hidden="true">
            <defs><clipPath id="logo-clip-{{ $t }}"><rect width="40" height="40" rx="9"/></clipPath></defs>
            <g clip-path="url(#logo-clip-{{ $t }})">
                <polygon points="0,0 28,0 0,28" fill="#009543"/>
                <polygon points="28,0 40,0 40,12 12,40 0,40 0,28" fill="#fbde4a"/>
                <polygon points="40,12 40,40 12,40" fill="#dc241f"/>
            </g>
        </svg>
        <i class="bi bi-shop" style="font-size:{{ round($t * 0.34) }}px"></i>
    </span>
@endif