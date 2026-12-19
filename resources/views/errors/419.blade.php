@extends('layouts.public')
@section('titre', '419')
@section('contenu')
@include('errors.contenu', ['code' => 419, 'titre' => __('Page expirée'), 'texte' => __('Votre session a expiré. Rechargez la page et réessayez.')])
@endsection