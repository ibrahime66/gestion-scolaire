@extends('layouts.app')

@section('title', 'Ajouter une Note')

@section('content')
    <h1>Ajouter une Note</h1>
    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="eleve_id" class="form-label">Élève</label>
            <select class="form-control" id="eleve_id" name="eleve_id" required>
                <option value="">-- Sélectionnez un élève --</option>
                @foreach($eleves as $eleve)
                <option value="{{ $eleve->id }}">{{ $eleve->prenom }} {{ $eleve->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="cours_id" class="form-label">Cours</label>
            <select class="form-control" id="cours_id" name="cours_id" required>
                <option value="">-- Sélectionnez un cours --</option>
                @foreach($cours as $cour)
                <option value="{{ $cour->id }}">{{ $cour->nom_cours }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="note" class="form-label">Note</label>
            <input type="number" step="0.01" min="0" max="20" class="form-control" id="note" name="note" required>
        </div>
        <button type="submit" class="btn btn-success">Ajouter la note</button>
    </form>
@endsection