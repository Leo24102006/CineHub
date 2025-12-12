@extends('layout.app')

@section('title', 'Ajouter un film')

@section('content')

    <div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

        <h2 class="text-3xl font-bold mb-6 text-center text-black">Ajouter un film</h2>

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

        {{-- AJOUT IMPORTANT : enctype pour l'image --}}
        <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="font-semibold text-black">Titre :</label>
                <input type="text" name="titre" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>


            <div>
                <label class="font-semibold text-black">Synopsis :</label>
                <textarea name="synopsis"
                          class="w-full border rounded p-2 mt-1 h-24 focus:ring focus:ring-red-300 text-black"></textarea>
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
                                   class="mr-2 rounded text-red-800 focus:ring-red-300">
                            <label for="genre_{{ $genre->id }}" class="text-black text-sm cursor-pointer select-none">
                                {{ $genre->nom }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-1">Vous pouvez sélectionner plusieurs genres.</p>
            </div>

            <div>
                <label class="font-semibold text-black">Date de sortie :</label>
                <input type="date" name="date_sortie"
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Durée (minutes) :</label>
                <input type="number" name="duree"
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Note :</label>
                <input type="number" step="0.1" name="note" min="0" max="5"
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            {{-- NOUVEAU CHAMP IMAGE (avec ton style) --}}
            <div>
                <label class="font-semibold text-black">Affiche du film :</label>
                <input type="file" name="image"
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black bg-white">
            </div>

            <button type="submit"
                    class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition">
                Ajouter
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
