@extends('layouts.public')
@section('titre', '403')
@section('contenu')
@include('errors.contenu', ['code' => 403, 'titre' => __('Accès refusé'), 'texte' => __("Vous n'avez pas l'autorisation d'ouvrir cette page.")])
@endsection