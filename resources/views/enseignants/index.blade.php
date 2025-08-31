@extends('layouts.app')

@section('title', 'Liste des Enseignants')

@section('content')
    <h1>Liste des Enseignants</h1>
    <a href="{{ route('enseignants.create') }}" class="btn btn-success mb-3">Ajouter un Enseignant</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Spécialité</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enseignants as $enseignant)
            <tr>
                <td>{{ $enseignant->nom }}</td>
                <td>{{ $enseignant->prenom }}</td>
                <td>{{ $enseignant->specialite }}</td>
                <td>{{ $enseignant->email }}</td>
                <td>
                    <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST" style="display:inline;">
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