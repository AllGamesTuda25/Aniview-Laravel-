<nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        {{-- LOGO --}}
        <a href="{{ route('animes.index') }}"
           class="text-2xl font-extrabold text-indigo-700 hover:text-indigo-800 transition">
            🎌 Aniview
        </a>

        {{-- LINKS --}}
        <div class="flex justify-center">

            <a href="{{ route('animes.index') }}"
              class="text-gray-700 font-semibold hover:text-indigo-600 transition">
                🏠 Listas de Animes
            </a>

        </div>
    </div>
</nav>
