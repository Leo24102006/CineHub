@extends('layout.app')

@section('title', 'Modifier un film')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold mb-6 text-center text-black">Modifier le film</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc ml-6">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('films.update', $film->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="font-semibold text-black">Titre :</label>
            <input type="text" name="titre" value="{{ $film->titre }}" required
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
        </div>

        <div>
            <label class="font-semibold text-black">Description :</label>
            <textarea name="description"
                      class="w-full border rounded p-2 mt-1 h-24 focus:ring focus:ring-red-300 text-black">{{ $film->description }}</textarea>
        </div>

        <div>
            <label class="font-semibold text-black">Synopsis :</label>
            <textarea name="synopsis" required
                      class="w-full border rounded p-2 mt-1 h-24 focus:ring focus:ring-red-300 text-black">{{ $film->synopsis }}</textarea>
        </div>

        <div>
            <label class="font-semibold text-black mb-2 block">Genres :</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 bg-gray-50 p-3 rounded border border-gray-300">
                @foreach($genres as $genre)
                    <div class="flex items-center">
                        <input type="checkbox"
                               name="genres[]"
                               value="{{ $genre->id }}"
                               id="genre_{{ $genre->id }}"
                               {{-- VÉRIFICATION : Si le film a déjà ce genre, on coche la case --}}
                               @if($film->genres->contains($genre->id)) checked @endif
                               class="mr-2 rounded text-red-800 focus:ring-red-300">
                        <label for="genre_{{ $genre->id }}" class="text-black text-sm cursor-pointer select-none">
                            {{ $genre->nom }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="font-semibold text-black">Date de sortie :</label>
            <input type="date" name="date_sortie" value="{{ $film->date_sortie }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
        </div>

        <div>
            <label class="font-semibold text-black">Durée (minutes) :</label>
            <input type="number" name="duree" value="{{ $film->duree }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
        </div>

        <div>
            <label class="font-semibold text-black">Note :</label>
            <input type="number" step="0.1" name="note" min="0" max="10" value="{{ $film->note }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
        </div>
        <div class="border-t pt-4">
            <label class="font-semibold text-black">Affiche du film :</label>

            {{-- On affiche l'image actuelle si elle existe et n'est pas un placeholder --}}
            @if($film->affiche_url && !Str::contains($film->affiche_url, 'placehold.co'))
                <div class="mb-3">
                    <img src="{{ $film->affiche_url }}" alt="Affiche actuelle" class="w-32 h-48 object-cover rounded shadow-sm border">
                    <p class="text-sm text-gray-500 mt-1 italic">Image actuelle</p>
                </div>
            @endif

            <input type="file" name="image" accept="image/*"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black bg-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
            <p class="text-sm text-gray-500 mt-1">Laissez ce champ vide pour conserver l'image actuelle.</p>
        </div>
        <button type="submit"
                class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition">
            Mettre à jour
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('films.index') }}"
           class="text-red-800 hover:underline">
            ← Retour à la liste
        </a>
    </div>

</div>

@endsection
