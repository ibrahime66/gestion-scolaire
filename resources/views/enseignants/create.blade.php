@extends('layouts.app')

@section('title', 'Ajouter un Enseignant')

@section('content')
    <h1>Ajouter un nouvel enseignant</h1>
    <a href="{{ route('enseignants.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
    <form action="{{ route('enseignants.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
        <div class="mb-3">
            <label for="specialite" class="form-label">Spécialité</label>
            <input type="text" class="form-control" id="specialite" name="specialite" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
@endsection