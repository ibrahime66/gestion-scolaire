@extends('layouts.app')
@section('title', 'Portail Parent')
@section('content')
    <h1>Bienvenue, {{ Auth::user()->name }} !</h1>
    <h2 class="mt-4">Vos Enfants</h2>
    @if($enfants->isEmpty())
        <div class="alert alert-info">Aucun enfant n'est associé à votre compte.</div>
    @else
        @foreach($enfants as $enfant)
            <h3>{{ $enfant->name }} ({{ $enfant->eleve->classe->nom_classe ?? 'Classe non assignée' }})</h3>
            <h4 class="mt-3">Notes</h4>
            @php
                $notesEnfant = \App\Models\Note::with('cours')->where('eleve_id', $enfant->eleve->id)->get();
            @endphp
            @if($notesEnfant->isEmpty())
                <p>Cet enfant n'a pas de notes.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Cours</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notesEnfant as $note)
                            <tr>
                                <td>{{ $note->cours->nom_cours }}</td>
                                <td>{{ $note->note }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endforeach
    @endif
@endsection