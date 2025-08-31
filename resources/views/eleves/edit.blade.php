<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Élève</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Modifier l'élève : {{ $eleve->prenom }} {{ $eleve->nom }}</h1>
        <a href="{{ route('eleves.index') }}" class="btn btn-primary mb-3">Retour à la liste</a>
        <form action="{{ route('eleves.update', $eleve->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{ $eleve->nom }}" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="{{ $eleve->prenom }}" required>
            </div>
            <div class="mb-3">
                <label for="date_naissance" class="form-label">Date de Naissance</label>
                <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="{{ $eleve->date_naissance }}" required>
            </div>
            <div class="mb-3">
                <label for="classe_id" class="form-label">Classe</label>
                <select class="form-control" id="classe_id" name="classe_id" required>
                    @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" @if($eleve->classe_id == $classe->id) selected @endif>{{ $classe->nom_classe }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </form>
    </div>
</body>
</html>