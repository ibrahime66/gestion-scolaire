@extends('layouts.app')

@section('title', 'Modifier un Cours')

@section('content')
    <h1>Modifier le cours : {{ $cour->nom_cours }}</h1>
    <a href="{{ route('cours.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
    <form action="{{ route('cours.update', $cour->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom_cours" class="form-label">Nom du Cours</label>
            <input type="text" class="form-control" id="nom_cours" name="nom_cours" value="{{ $cour->nom_cours }}" required>
        </div>
        <div class="mb-3">
            <label for="enseignant_id" class="form-label">Enseignant</label>
            <select class="form-control" id="enseignant_id" name="enseignant_id" required>
                <option value="">-- Sélectionnez un enseignant --</option>
                @foreach($enseignants as $enseignant)
                <option value="{{ $enseignant->id }}" @if($cour->enseignant_id == $enseignant->id) selected @endif>{{ $enseignant->prenom }} {{ $enseignant->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
@endsection