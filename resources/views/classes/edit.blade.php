@extends('layouts.app')

@section('title', 'Modifier une Classe')

@section('content')
    <h1>Modifier la classe : {{ $classe->nom_classe }}</h1>
    <a href="{{ route('classes.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
    <form action="{{ route('classes.update', $classe->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom_classe" class="form-label">Nom de la Classe</label>
            <input type="text" class="form-control" id="nom_classe" name="nom_classe" value="{{ $classe->nom_classe }}" required>
        </div>
        <div class="mb-3">
            <label for="enseignant_id" class="form-label">Enseignant Principal</label>
            <select class="form-control" id="enseignant_id" name="enseignant_id">
                <option value="">-- Non assigné --</option>
                @foreach($enseignants as $enseignant)
                <option value="{{ $enseignant->id }}" @if($classe->enseignant_id == $enseignant->id) selected @endif>{{ $enseignant->prenom }} {{ $enseignant->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
@endsection