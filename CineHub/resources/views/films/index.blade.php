@extends('layout.app')

@section('title', 'Liste des films')

@section('content')
    <div class="px-[5%] py-10">

        <h1 class="text-3xl font-bold mb-6 text-center text-white">Liste des films</h1>

        <div class="flex justify-center mb-6">
            <a href="{{ route('films.create') }}"
               class="bg-red-800 text-white px-6 py-2 rounded-xl hover:bg-red-900 transition shadow">
                Ajouter un film
            </a>
        </div>

        <form method="GET" action="{{ route('films.index') }}" class="flex justify-center mb-8">
            <input
                type="text"
                name="search"
                placeholder="Rechercher un film..."
                value="{{ $search ?? '' }}"
                class="border border-gray-300 rounded-xl px-4 py-2 w-1/3 shadow focus:outline-none focus:ring focus:ring-red-600 text-white bg-transparent"
            >
            <button
                type="submit"
                class="ml-4 bg-red-800 text-white px-4 py-2 rounded-xl hover:bg-red-900 transition"
            >
                Rechercher
            </button>
        </form>

        {{-- Affichage des messages --}}
        @if (session('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-600 text-white p-3 rounded mb-4 text-center">
                {{ session('error') }}
            </div>
        @endif

        @if($films->count() > 0)

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                @foreach($films as $film)
                    <div class="relative group bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                        <a href="{{ route('films.show', $film->id) }}" class="block">

                            {{-- LOGIQUE PHP POUR L'IMAGE (Invisible pour le design) --}}
                            @php
                                $affiche = $film->medias->where('type', 'image')->first();
                                // Si c'est une URL externe (http) on l'affiche direct, sinon on ajoute 'storage/'
                                if ($affiche) {
                                    $src = Str::startsWith($affiche->url, 'http') ? $affiche->url : asset('storage/' . $affiche->url);
                                } else {
                                    $src = 'https://placehold.co/600x900?text=Pas+d\'image';
                                }
                            @endphp

                            <img
                                src="{{ $src }}"
                                alt="{{ $film->titre }}"
                                class="w-full h-64 object-cover transition duration-300 group-hover:blur-sm"
                            >

                            <div class="p-5">
                                <h3 class="text-xl font-bold mb-2 text-black">{{ $film->titre }}</h3>

                                {{-- Affichage des genres (Nouveau) --}}
                                <div class="mb-2">
                                    @foreach($film->genres as $genre)
                                        <span class="text-xs text-red-800 font-bold mr-1 uppercase">{{ $genre->nom }}</span>
                                    @endforeach
                                </div>

                                <p class="text-gray-600 h-13 overflow-hidden line-clamp-3">
                                    {{ $film->synopsis }}
                                </p>
                            </div>

                        </a>

                        <div class="px-5 pb-5 -mt-2">
                            <div class="flex justify-between mt-2">

                                <a href="{{ route('films.show', $film->id) }}"
                                   class="inline-block bg-red-800 text-white px-4 py-2 rounded-xl hover:bg-red-900 transition">
                                    Voir les détails
                                </a>

                                <form action="{{ route('films.destroy', $film->id) }}" method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce film ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-gray-300 text-red-600 px-4 py-2 rounded-xl hover:bg-gray-400 transition">
                                        Supprimer
                                    </button>
                                </form>

                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

        @else
            <h3 class="text-center text-xl mt-10 text-white">Aucun film trouvé.</h3>
        @endif

    </div>
@endsection
