<x-header />

<x-layout.guest>

    <div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

        <h2 class="text-3xl font-bold mb-6 text-center text-black">Inscription</h2>

        <p class="text-center text-gray-600 mb-6">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="text-red-800 font-semibold hover:underline">
                Connectez-vous ici
            </a>
        </p>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label class="font-semibold text-black">Nom :</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Prénom :</label>
                <input type="text" name="firstname" value="{{ old('firstname') }}" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Adresse mail :</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Mot de passe :</label>
                <input type="password" name="password" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <div>
                <label class="font-semibold text-black">Confirmez le mot de passe :</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black">
            </div>

            <button type="submit"
                    class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition">
                S’inscrire
            </button>
        </form>


    </div>

</x-layout.guest>
