@extends('layouts.app')

@section('title', 'Portail Élève')

@section('content')
    <h1>Bienvenue, {{ $eleve->prenom }} {{ $eleve->nom }} !</h1>
    <p>Votre rôle : Élève</p>
    <p>Ici, vous pouvez voir vos notes et votre emploi du temps.</p>
@endsection

@extends('layouts.app')

@section('title', 'Portail Élève')

@section('content')
    <h1>Bienvenue, {{ $eleve->prenom }} {{ $eleve->nom }} !</h1>
    <p>Votre rôle : Élève</p>

    <h2 class="mt-4">Mes Notes</h2>
    @if($notes->isEmpty())
        <div class="alert alert-info">Vous n'avez pas encore de notes.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Cours</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notes as $note)
                    <tr>
                        <td>{{ $note->cours->nom_cours }}</td>
                        <td>{{ $note->note }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection