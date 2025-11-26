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

    <div class="space-y-4 text-lg">
        <p><strong class="text-red-800">Titre :</strong> {{ $film->titre }}</p>

        <p><strong class="text-red-800">Description :</strong><br>
            <span class="text-gray-700">{{ $film->description }}</span>
        </p>

        <p><strong class="text-red-800">Genre :</strong> {{ $film->genre }}</p>

        <p><strong class="text-red-800">Date de sortie :</strong> {{ $film->date_sortie }}</p>

        <p><strong class="text-red-800">Durée :</strong> {{ $film->duree }} minutes</p>

        <p><strong class="text-red-800">Note :</strong> {{ $film->note }}/10</p>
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
