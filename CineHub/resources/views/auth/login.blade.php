<x-layout.guest>

    <div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">

        <h2 class="text-3xl font-bold mb-6 text-center text-black">Connexion</h2>

        <p class="text-center text-gray-600 mb-6">
            Pas encore inscrit ?
            <a href="{{ route('register') }}" class="text-red-800 font-semibold hover:underline">
                Inscrivez-vous ici
            </a>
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

        <!-- FORMULAIRE -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="font-semibold text-black">Adresse mail :</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black"
                >
            </div>

            <div>
                <div class="flex justify-between items-center">
                    <label class="font-semibold text-black">Mot de passe :</label>
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-red-800 hover:underline">
                        Mot de passe oublié ?
                    </a>
                </div>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black"
                >
            </div>

            <!-- Checkbox -->
            <div class="flex items-center gap-2">
                <input
                    id="remember-me"
                    name="remember"
                    type="checkbox"
                    class="border rounded text-red-800 focus:ring-red-300"
                >
                <label for="remember-me" class="text-black">
                    Rester connecté
                </label>
            </div>

            <button
                type="submit"
                class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition"
            >
                Se connecter
            </button>

        </form>

    </div>

</x-layout.guest>
