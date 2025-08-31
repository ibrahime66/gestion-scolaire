@extends('layouts.app')

@section('title', 'Ajouter un Élève')

@section('content')
    <h1>Ajouter un nouvel élève</h1>
    <a href="{{ route('eleves.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
    <form action="{{ route('eleves.store') }}" method="POST">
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
            <label for="date_naissance" class="form-label">Date de Naissance</label>
            <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
        </div>
        <div class="mb-3">
            <label for="classe_id" class="form-label">Classe</label>
            <select class="form-control" id="classe_id" name="classe_id" required>
                <option value="">-- Sélectionnez une classe --</option>
                @foreach($classes as $classe)
                <option value="{{ $classe->id }}">{{ $classe->nom_classe }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
@endsection