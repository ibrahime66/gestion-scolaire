@extends('layouts.app')

@section('title', 'Portail Enseignant')

@section('content')
    <h1>Bienvenue, {{ $enseignant->prenom }} {{ $enseignant->nom }} !</h1>
    <p>Votre rôle : Enseignant</p>
    <p>Ici, vous pouvez voir vos cours, vos classes et gérer les notes.</p>
@endsection