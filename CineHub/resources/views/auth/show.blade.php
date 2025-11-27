@extends('layout.app')

@section('title', 'Profil de l\'utilisateur')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold mb-6 text-center text-black">Profil de l'utilisateur</h2>

    {{-- Avatar ou image par défaut --}}
    <div class="flex justify-center mb-6">
        <img src="{{ $user->avatar ?? asset('images/default-avatar.png') }}"
             alt="{{ $user->name }}"
             class="w-32 h-32 rounded-full object-cover shadow">
    </div>

    <div class="space-y-4 text-lg text-black">

        <p>
            <strong class="text-red-800">Nom complet :</strong>
            <span class="text-black">{{ $user->name ?? '-' }}</span>
        </p>

        <p>
            <strong class="text-red-800">Prénom :</strong>
            <span class="text-black">{{ $user->prenom ?? '-' }}</span>
        </p>

        <p>
            <strong class="text-red-800">Nom :</strong>
            <span class="text-black">{{ $user->nom ?? '-' }}</span>
        </p>

        <p>
            <strong class="text-red-800">Email :</strong>
            <span class="text-black">{{ $user->email }}</span>
        </p>

    </div>

    <div class="flex justify-between items-center mt-10">

        <a href="{{ route('users.edit', $user->id) }}"
           class="bg-blue-700 text-white px-6 py-2 rounded-xl hover:bg-blue-800 transition">
            Modifier
        </a>

        <a href="{{ route('users.index') }}"
           class="text-red-800 hover:underline text-lg">
            ← Retour à la liste
        </a>

    </div>

</div>

@endsection
