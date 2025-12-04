@extends('layout.app')

@section('title', 'Créer un compte')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold mb-6 text-center text-black">Créer un compte</h2>
    <p class="text-gray-600 mb-6 text-center">
        Remplissez le formulaire ci-dessous pour créer votre compte.
    </p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nom -->
        <div>
            <label for="nom" class="font-semibold text-black">Nom <span class="text-red-500">*</span></label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('nom') border-red-500 @enderror"
                   required autofocus>
            @error('nom')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Prénom -->
        <div>
            <label for="prenom" class="font-semibold text-black">Prénom <span class="text-red-500">*</span></label>
            <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('prenom') border-red-500 @enderror"
                   required>
            @error('prenom')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="font-semibold text-black">Email <span class="text-red-500">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('email') border-red-500 @enderror"
                   required>
            @error('email')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="font-semibold text-black">Mot de passe <span class="text-red-500">*</span></label>
            <input id="password" type="password" name="password"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('password') border-red-500 @enderror"
                   required>
            @error('password')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirmation -->
        <div>
            <label for="password_confirmation" class="font-semibold text-black">Confirmer le mot de passe <span class="text-red-500">*</span></label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black" required>
        </div>

        <button type="submit"
                class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition">
            S'inscrire
        </button>

    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-red-800 hover:underline">
            Retour à la connexion
        </a>
    </div>

</div>
@endsection
