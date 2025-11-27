<nav class="flex justify-between items-center px-[3vw] py-2 bg-black border-b-4 border-white overflow-x-auto whitespace-nowrap">

<div class="flex items-center flex-shrink-0">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/Cine.png') }}" alt="Logo CineHub" class="h-24">
        </a>
    </div>

    <ul class="flex gap-6 ml-10">
        <li class="flex-shrink-0">
            <a href="{{ url('/') }}" class="bg-red-800 text-white px-4 py-1 rounded hover:text-[#310000]">Tendances</a>
        </li>
        <li class="flex-shrink-0">
            <a href="{{ url('/presentation') }}" class="bg-red-800 text-white px-4 py-1 rounded hover:text-[#310000]">Presentation</a>
        </li>
        <li class="flex-shrink-0">
            <a href="{{ url('/contact') }}" class="bg-red-800 text-white px-4 py-1 rounded hover:text-[#310000]">Contact</a>
        </li>
        <li class="flex-shrink-0">
            <a href="{{ url('/films') }}" class="bg-red-800 text-white px-4 py-1 rounded hover:text-[#310000]">Films</a>
        </li>
    </ul>

    <div class="flex gap-4">
        <button class="border border-white rounded px-3 py-1 hover:text-red-800 flex-shrink-0 min-w-[120px]">
            Se connecter
        </button>

        <button class="border border-white rounded px-3 py-1 hover:text-red-800 flex-shrink-0 min-w-[120px]">
            S’inscrire
        </button>
    </div>

</nav>
