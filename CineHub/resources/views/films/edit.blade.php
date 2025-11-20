<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un film</title>
</head>
<body>

<h2>Modifier le film</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('films.update', $film->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Titre :</label><br>
    <input type="text" name="titre" value="{{ $film->titre }}" required><br><br>

    <label>Description :</label><br>
    <textarea name="description">{{ $film->description }}</textarea><br><br>

    <label>Genre :</label><br>
    <input type="text" name="genre" value="{{ $film->genre }}"><br><br>

    <label>Date de sortie :</label><br>
    <input type="date" name="date_sortie" value="{{ $film->date_sortie }}"><br><br>

    <label>Durée :</label><br>
    <input type="number" name="duree" value="{{ $film->duree }}"><br><br>

    <label>Note :</label><br>
    <input type="number" step="0.1" name="note" value="{{ $film->note }}" min="0" max="10"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('films.index') }}">Retour à la liste</a>

</body>
</html>
