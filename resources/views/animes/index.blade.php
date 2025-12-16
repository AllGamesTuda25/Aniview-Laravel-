@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <h1 class="text-4xl font-extrabold text-indigo-700 mb-8">
        ⭐ Animes para Review
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach($animes as $anime)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:scale-105 transition">

                @if($anime->image)
                    <img src="{{ asset('storage/'.$anime->image) }}"
                         class="w-full h-56 object-cover">
                @endif

                <div class="p-5">

                    <h2 class="text-xl font-bold text-indigo-700 mb-2">
                        {{ $anime->title }}
                    </h2>

                    <p class="text-gray-700 text-sm mb-4 line-clamp-3">
                        {{ $anime->description }}
                    </p>

                    <div class="text-yellow-500 mb-3">
                        ⭐ {{ number_format($anime->reviews->avg('rating'), 1) ?? '0' }}/5
                    </div>

                    <div class="flex justify-between items-center">

                        <a href="{{ route('animes.show', $anime->id) }}"
                           class="text-indigo-600 font-semibold hover:underline">
                            Ver reviews →
                        </a>

                        <a href="{{ route('animes.edit', $anime->id) }}"
                           class="text-yellow-500 hover:text-yellow-600">
                            ✏️
                        </a>
                        
                         {{-- EXCLUIR --}}
                                <form action="{{ route('animes.destroy', $anime->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Deseja excluir este anime?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 rounded-full text-sm font-semibold
                                                   bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        🗑 Excluir
                                    </button>
                                </form>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
 {{-- BOTÃO ADICIONAR --}}
        <a href="{{ route('animes.create') }}"
           class="fixed bottom-6 right-6
          bg-indigo-600 text-yellow-300
          w-16 h-16 flex items-center justify-center
          rounded-full shadow-2xl
          hover:bg-indigo-700 transition
          text-3xl font-bold z-50">
            ➕ Adicionar Anime
        </a>
@endsection
