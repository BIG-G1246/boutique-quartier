@extends('layouts.public')
@section('titre', '429')
@section('contenu')
@include('errors.contenu', ['code' => 429, 'titre' => __('Trop de tentatives'), 'texte' => __('Patientez une minute puis réessayez.')])
@endsection