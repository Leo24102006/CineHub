@extends('layouts.app')

@section('title', 'Liste des films')

@section('content')
    <section class="py-16 px-[5%]">
        <h1 class="text-3xl font-bold mb-8">Liste des films </h1>

        <div class="flex flex-wrap gap-6">
            @forelse($films as $film)
                <x-film-card :film="$film" />
            @empty
                <p>Aucun film dans la base.</p>
            @endforelse
        </div>
    </section>
@endsection
