@extends('layouts.app')

@section('title', 'Liste des Classes')

@section('content')
    <h1>Liste des Classes</h1>
    <a href="{{ route('classes.create') }}" class="btn btn-success mb-3">Ajouter une Classe</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom de la Classe</th>
                <th>Enseignant Principal</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classes as $classe)
            <tr>
                <td>{{ $classe->nom_classe }}</td>
                <td>{{ $classe->enseignant->prenom ?? 'Non assigné' }} {{ $classe->enseignant->nom ?? '' }}</td>
                <td>
                    <a href="{{ route('classes.edit', $classe->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('classes.destroy', $classe->id) }}" method="POST" style="display:inline;">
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