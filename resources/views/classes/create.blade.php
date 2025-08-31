@extends('layouts.app')

@section('title', 'Ajouter une Classe')

@section('content')
    <h1>Ajouter une nouvelle classe</h1>
    <a href="{{ route('classes.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
    <form action="{{ route('classes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom_classe" class="form-label">Nom de la Classe</label>
            <input type="text" class="form-control" id="nom_classe" name="nom_classe" required>
        </div>
        <div class="mb-3">
            <label for="enseignant_id" class="form-label">Enseignant Principal</label>
            <select class="form-control" id="enseignant_id" name="enseignant_id">
                <option value="">-- Non assigné --</option>
                @foreach($enseignants as $enseignant)
                <option value="{{ $enseignant->id }}">{{ $enseignant->prenom }} {{ $enseignant->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
@endsection