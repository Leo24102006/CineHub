@extends('layout.accueil')

@section('title', 'Réinitialiser le mot de passe')

@section('content')

<div class="max-w-md mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold mb-6 text-center text-black">
        <i class="fas fa-lock-open"></i> Réinitialiser le mot de passe
    </h2>

    <p class="text-gray-600 mb-6 text-center">
        Entrez votre nouveau mot de passe ci-dessous.
    </p>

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

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Champ Email --}}
        <div>
            <label for="email" class="font-semibold text-black">
                Adresse email <span class="text-red-500">*</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('email') border-red-500 @enderror"
                required
                autofocus
            >
            @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Champ Nouveau mot de passe --}}
        <div>
            <label for="password" class="font-semibold text-black">
                Nouveau mot de passe <span class="text-red-500">*</span>
            </label>
            <input
                type="password"
                id="password"
                name="password"
                class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('password') border-red-500 @enderror"
                placeholder="Minimum 8 caractères"
                required
            >
            @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Champ Confirmation mot de passe --}}
        <div>
            <label for="password_confirmation" class="font-semibold text-black">
                Confirmer le mot de passe <span class="text-red-500">*</span>
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black"
                required
            >
        </div>

        {{-- Bouton de soumission --}}
        <button
            type="submit"
            class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition"
        >
            <i class="fas fa-check"></i> Réinitialiser le mot de passe
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-red-800 hover:underline">
            <i class="fas fa-arrow-left"></i> Retour à la connexion
        </a>
    </div>

</div>

@endsection
