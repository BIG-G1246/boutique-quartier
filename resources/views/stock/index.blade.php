@extends('layouts.app')

@section('titre', __('Mouvements de stock'))

@section('contenu')
<h1 class="h3 mb-4">{{ __('Mouvements de stock') }}</h1>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-sm {{ $type ? 'btn-outline-primary' : 'btn-primary' }}" href="{{ route('stock.index') }}">{{ __('Tous les types') }}</a>
    @foreach ($types as $cle => $libelle)
        <a class="btn btn-sm {{ $type === $cle ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('stock.index', ['type' => $cle]) }}">{{ __($libelle) }}</a>
    @endforeach
</div>

<div class="carte p-3">
    @include('stock.tableau', ['avecProduit' => true])
</div>
@endsection
