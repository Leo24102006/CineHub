<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CineHub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-black text-white min-h-screen flex flex-col">

{{-- Conteneur principal --}}
<div class="flex-grow flex items-center justify-center px-4">

    {{-- Carte centrale comme sur les formulaires films --}}
    <div class="w-full max-w-md bg-white text-black p-8 rounded-xl shadow-lg mt-10">

        {{-- Le contenu dynamique (login, register, reset password, etc.) --}}
        {{ $slot }}

    </div>
</div>

</body>
</html>
