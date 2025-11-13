<div class="w-48 bg-slate-800 rounded-xl overflow-hidden shadow">
    <div class="h-64 bg-cover bg-center"
         style="background-image: url('{{ $film['image'] }}');">
    </div>
    <div class="p-3">
        <h3 class="text-sm font-bold">{{ $film['titre'] }}</h3>
        <p class="text-xs text-slate-300">Sortie : {{ $film['annee'] }}</p>
        <p class="text-xs">{{ $film['note'] }}/5</p>
    </div>
</div>
