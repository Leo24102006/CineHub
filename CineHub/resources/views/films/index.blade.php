<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des films</title>
</head>
<body>

<h2>La liste des films</h2>

<form method="GET" action="{{ route('films.index') }}" style="margin-bottom:20px;">
    <label for="search">Rechercher un film :</label>
    <input
        type="text"
        name="search"
        id="search"
        value="{{ $search ?? '' }}"
        placeholder="Tapez un titre..."
    >
    <button type="submit">Rechercher</button>
</form>

@if($films->count() > 0)

    <ul>
        @foreach ($films as $film)
            <div class="card">
                <img src="{{ $film->media }}" class="card-img-top" alt="{{ $film->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $film->title }}</h5>
                    <p class="card-text">{{ $film->description }}</p>
                    <a href="{{ route('films.show', $film->id) }}" class="btn btn-primary">Voir les détails</a>
                </div>
            </div>
        @endforeach

    </ul>

@else

    <h3>Aucun film disponible</h3>

@endif
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

</body>
</html>
