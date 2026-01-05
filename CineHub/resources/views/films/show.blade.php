@extends('layout.app')

@section('title', 'Détails du film')

@section('content')

    <div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

        <h2 class="text-3xl font-bold mb-6 text-center text-black">Détails du film</h2>

        {{-- Image du film --}}
        @php
            $affiche = $film->medias->where('type', 'image')->first();
            $src = $affiche ? (Str::startsWith($affiche->url, 'http') ? $affiche->url : asset('storage/' . $affiche->url)) : null;
        @endphp

        @if ($src)
            <img src="{{ $src }}" alt="{{ $film->titre }}"
                 class="w-full h-80 object-cover rounded-xl mb-6 shadow">
        @endif

        <div class="space-y-4 text-lg text-black">

            <p>
                <strong class="text-red-800">Titre :</strong>
                <span class="text-black">{{ $film->titre }}</span>
            </p>

            <p>
                <strong class="text-red-800">Synopsis :</strong><br>
                <span class="text-gray-700">{{ $film->synopsis }}</span>
            </p>

            <p>
                <strong class="text-red-800">Genre :</strong>
                @foreach($film->genres as $genre)
                    <span class="text-black bg-gray-200 px-2 py-1 rounded text-sm mr-1">{{ $genre->nom }}</span>
                @endforeach
            </p>

            <p>
                <strong class="text-red-800">Date de sortie :</strong>
                <span class="text-black">{{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}</span>
            </p>

            <p>
                <strong class="text-red-800">Durée :</strong>
                <span class="text-black">{{ $film->duree }} minutes</span>
            </p>

            <p>
                <strong class="text-red-800">Note :</strong>
                <span class="text-black">{{ $film->note }}/5</span>
            </p>

            <div class="border-t pt-4 mt-4">
                <strong class="text-red-800">Acteurs :</strong>
                <ul class="list-disc ml-5 mt-2 text-gray-700 text-base">
                    @forelse($film->acteurs as $acteur)
                        <li>
                            <span class="font-bold">{{ $acteur->nom }}</span>
                            <span class="italic text-gray-500">- {{ $acteur->pivot->role ?? 'Rôle inconnu' }}</span>
                        </li>
                    @empty
                        <li>Aucun acteur renseigné.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="mt-10 border-t pt-6">
            <h3 class="text-2xl font-bold text-black mb-4">Galerie</h3>

            @if($film->medias->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($film->medias as $media)
                        <div class="relative group border rounded-lg overflow-hidden bg-gray-50">

                            {{-- Affichage selon le type --}}
                            @if($media->type === 'image')
                                <img src="{{ Str::startsWith($media->url, 'http') ? $media->url : asset('storage/' . $media->url) }}"
                                     class="w-full h-32 object-cover">
                            @elseif($media->type === 'video')
                                <video class="w-full h-32 object-cover bg-black">
                                    <source src="{{ Str::startsWith($media->url, 'http') ? $media->url : asset('storage/' . $media->url) }}" type="video/mp4">
                                </video>
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="text-white text-2xl">▶</span>
                                </div>
                            @else
                                <div class="w-full h-32 flex items-center justify-center bg-gray-200 text-gray-500">
                                    📄 {{ $media->type }}
                                </div>
                            @endif

                            {{-- Bouton Supprimer (visible au survol) --}}
                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <form action="{{ route('medias.delete', $media->id) }}" method="POST" onsubmit="return confirm('Supprimer ce média ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 italic">Aucun média supplémentaire pour ce film.</p>
            @endif
        </div>

        <div class="mt-10 bg-gray-100 p-6 rounded-xl border border-gray-200">
            <h4 class="text-xl font-bold text-black mb-4">Ajouter un média</h4>

            <form action="{{ route('medias.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-4 items-end">
                @csrf
                <input type="hidden" name="film_id" value="{{ $film->id }}">

                <div class="flex-1 w-full">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fichier (Image, Vidéo...)</label>
                    <input type="file" name="file" required
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                </div>

                <div class="flex-1 w-full">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                    <input type="text" name="description" placeholder="Ex: Affiche de ..."
                           class="w-full border rounded px-3 py-2 text-black focus:ring focus:ring-red-300">
                </div>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition h-10">
                    Télécharger
                </button>
            </form>
        </div>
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
