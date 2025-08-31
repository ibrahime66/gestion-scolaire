@extends('layouts.app')

@section('title', 'Gestion des Cours')

@section('content')
    <h1>Gestion des Cours</h1>
    <a href="{{ route('cours.create') }}" class="btn btn-success mb-3">Ajouter un Cours</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom du Cours</th>
                <th>Enseignant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cours as $cour)
            <tr>
                <td>{{ $cour->nom_cours }}</td>
                <td>{{ $cour->enseignant->prenom }} {{ $cour->enseignant->nom }}</td>
                <td>
                    <a href="{{ route('cours.edit', $cour->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('cours.destroy', $cour->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection