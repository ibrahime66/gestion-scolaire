@extends('layouts.app')

@section('title', 'Liste des Élèves')

@section('content')
    <h1>Liste des Élèves</h1>
    <a href="{{ route('eleves.create') }}" class="btn btn-success mb-3">Ajouter un Élève</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de Naissance</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eleves as $eleve)
            <tr>
                <td>{{ $eleve->nom }}</td>
                <td>{{ $eleve->prenom }}</td>
                <td>{{ $eleve->date_naissance }}</td>
                <td>{{ $eleve->classe->nom_classe ?? 'Non assigné' }}</td>
                <td>
                    <a href="{{ route('eleves.edit', $eleve->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('eleves.destroy', $eleve->id) }}" method="POST" style="display:inline;">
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