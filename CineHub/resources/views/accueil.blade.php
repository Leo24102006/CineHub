@extends('layout.app')

@section('title', 'Accueil')

@section('content')
<section class="relative h-[400px] flex items-center mt-12 overflow-hidden">
    <div class="absolute inset-0 bg-center bg-cover opacity-50" style="background-image: url('https://picsum.photos/1200/400?random=1');"></div>
    <h1 class="relative z-10 ml-6 text-4xl font-bold">MIEUX NOTÉ</h1>
</section>

<section class="py-16 px-[5%]">
    <div class="mb-12">
        <h2 class="text-xl mb-4 font-bold">Top 5 des films de la semaine</h2>
        <div class="flex flex-wrap justify-center gap-8">
            @for($i=1; $i<=5; $i++)
            <div class="w-40 h-60 bg-cover rounded-xl shadow hover:scale-105 hover:shadow-lg transition"
                 style="background-image: url('https://picsum.photos/200/300?random={{ $i }}');"></div>
            @endfor
        </div>
    </div>

    <div>
        <h2 class="text-xl mb-4 font-bold">Top 5 des séries de la semaine</h2>
        <div class="flex flex-wrap justify-center gap-8">
            @for($i=6; $i<=10; $i++)
            <div class="w-40 h-60 bg-cover rounded-xl shadow hover:scale-105 hover:shadow-lg transition"
                 style="background-image: url('https://picsum.photos/200/300?random={{ $i }}');"></div>
            @endfor
        </div>
    </div>
</section>
@endsection
