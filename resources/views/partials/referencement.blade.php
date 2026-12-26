{{-- Titre et aperçu montrés par Google, WhatsApp et Facebook. Une page les change avec @section('description'). --}}
@php
    $description = trim($__env->yieldContent('description')) ?: __('Stock, ventes, tickets, caisse et dettes des clients : une application simple pour les boutiques de quartier, en français et en lingala.');
    $titre = html_entity_decode(trim($__env->yieldContent('titre')), ENT_QUOTES) . ' · ' . config('app.name');
@endphp
<meta name="description" content="{{ html_entity_decode($description, ENT_QUOTES) }}">
@if (request()->routeIs('accueil', 'confidentialite', 'conditions'))
<link rel="canonical" href="{{ url()->current() }}">
@else
<meta name="robots" content="noindex">
@endif
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $titre }}">
<meta property="og:description" content="{{ html_entity_decode($description, ENT_QUOTES) }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('img/apercu.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="fr_FR">
<meta name="twitter:card" content="summary_large_image">
