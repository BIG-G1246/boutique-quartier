@extends('layouts.public')
@section('titre', '404')
@section('contenu')
@include('errors.contenu', ['code' => 404, 'titre' => __('Page introuvable'), 'texte' => __("Cette page n'existe pas.")])
@endsection