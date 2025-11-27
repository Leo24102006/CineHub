@extends('layout.app')

@section('title', 'Ajouter un film')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">
    <!-- resources/views/auth/register.blade.php -->

    <x-guest-layout>
        <h2>Créer un compte</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nom -->
            <div>
                <label for="nom">Nom</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required autofocus>
                @error('nom')
                <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Prénom -->
            <div>
                <label for="prenom">Prénom</label>
                <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" required>
                @error('prenom')
                <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
                @error('email')
                <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirmation -->
            <div>
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <button type="submit">
                S'inscrire
            </button>
        </form>
    </x-guest-layout>

</div>

@endsection
