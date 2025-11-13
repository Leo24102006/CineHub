<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des films</title>
</head>
<body>
<h2>La liste des films</h2>

@if(!empty($films) && $films->count() > 0)
<ul>
    @foreach($films as $film)
    <li>
        <strong>{{ $film->titre }}</strong> 
        (réalisateur : {{ $film->realisateur ?? 'Inconnu' }}, année : {{ $film->annee ?? '—' }})
    </li>
    @endforeach
</ul>
@else
<h3>Aucun film disponible</h3>
@endif

</body>
</html>
