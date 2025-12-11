@extends('layout.app')

@section('title', 'Détails du film')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold mb-6 text-center text-black">Détails du film</h2>

    {{-- Image du film s'il y en a une --}}
    @if ($film->media)
    <img src="{{ $film->media }}" alt="{{ $film->titre }}"
         class="w-full h-80 object-cover rounded-xl mb-6 shadow">
    @endif

    <div class="space-y-4 text-lg text-black">
        <p><strong class="text-red-800">Titre :</strong> <span class="text-black">{{ $film->titre }}</span></p>
        <p><strong class="text-red-800">Description :</strong><br><span class="text-gray-700">{{ $film->description }}</span></p>
        <p><strong class="text-red-800">Synopsis :</strong><br><span class="text-gray-700">{{ $film->synopsis }}</span></p>
        <p><strong class="text-red-800">Genre :</strong> <span class="text-black">{{ $film->genre }}</span></p>
        <p><strong class="text-red-800">Date de sortie :</strong> <span class="text-black">{{ $film->date_sortie }}</span></p>
        <p><strong class="text-red-800">Durée :</strong> <span class="text-black">{{ $film->duree }} minutes</span></p>
        <p><strong class="text-red-800">Note :</strong> <span class="text-black">{{ $film->note }}/5</span></p>
    </div>

    {{-- Liste des commentaires --}}
    <div class="mt-10 bg-gray-100 p-6 rounded-xl shadow-lg">
        <h3 class="text-2xl font-bold mb-4 text-black">Commentaires</h3>

        @if($film->commentaires->isEmpty())
        <p class="text-gray-700">Aucun commentaire pour ce film.</p>
        @else
        <ul class="space-y-4">
            @foreach($film->commentaires as $commentaire)
            @if($commentaire->statut === 'valide' || (auth()->check() && in_array(auth()->user()->role, ['admin', 'manager'])))
            <li class="bg-white p-4 rounded-lg shadow">
                <p class="font-semibold text-black">{{ $commentaire->user->name }} :</p>
                <p class="text-gray-700">{{ $commentaire->content }}</p>
                <p class="text-gray-500 text-sm">Note : {{ $commentaire->note }}/5</p>
                <p class="text-gray-400 text-xs">Statut : {{ $commentaire->statut }}</p>
            </li>
            @endif
            @endforeach
        </ul>
        @endif
    </div>

    {{-- Formulaire pour ajouter un commentaire --}}
    @if(auth()->check())
    <div class="mt-6 bg-white p-6 rounded-xl shadow">
        <h4 class="text-xl font-semibold mb-4">Ajouter un commentaire</h4>
        <form action="{{ route('commentaires.store', $film) }}" method="POST">
            @csrf
            <textarea name="content" placeholder="Votre commentaire"
                      class="w-full p-3 border rounded mb-3" required></textarea>

            <input type="number" name="note" min="0" max="5" step="0.5"
                   placeholder="Note sur 5" class="w-24 p-2 border rounded mb-3" required>

            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Envoyer
            </button>
        </form>
    </div>
    @endif

    {{-- Boutons Modifier et Retour --}}
    <div class="flex justify-between items-center mt-10">
        <a href="{{ route('films.edit', $film->id) }}"
           class="bg-blue-700 text-white px-6 py-2 rounded-xl hover:bg-blue-800 transition">
            Modifier
        </a>

        <a href="{{ route('films.index') }}"
           class="text-red-800 hover:underline text-lg">
            ← Retour à la liste
        </a>
    </div>

</div>

@endsection
