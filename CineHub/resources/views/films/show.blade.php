<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails du film</title>
</head>
<body>

<h2>Détails du film</h2>

<p><strong>Titre :</strong> {{ $film->titre }}</p>
<p><strong>Description :</strong> {{ $film->description }}</p>
<p><strong>Genre :</strong> {{ $film->genre }}</p>
<p><strong>Date de sortie :</strong> {{ $film->date_sortie }}</p>
<p><strong>Durée :</strong> {{ $film->duree }} minutes</p>
<p><strong>Note :</strong> {{ $film->note }}</p>

<a href="{{ route('films.edit', $film->id) }}">Modifier</a>
<br>
<a href="{{ route('films.index') }}">Retour à la liste</a>

</body>
</html>
