@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6">

    {{-- Mensagem de sucesso --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Card do Anime --}}
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-10">

        @if($anime->image)
            <img src="{{ asset('storage/'.$anime->image) }}"
                 class="w-full h-80 object-cover">
        @endif

        <div class="p-8">

            <div class="flex justify-between items-start mb-4">
                <h1 class="text-4xl font-extrabold text-indigo-700">
                    {{ $anime->title }}
                </h1>

                {{-- Botões Editar / Excluir --}}
                <div class="flex gap-2">
                    <a href="{{ route('animes.edit', $anime->id) }}"
                       class="bg-yellow-400 text-gray-900 px-4 py-2 rounded-lg
                              hover:bg-yellow-500 transition shadow font-semibold">
                        ✏️ Editar
                    </a>

                    <form action="{{ route('animes.destroy', $anime->id) }}" method="POST"
                          onsubmit="return confirm('Tem certeza que deseja excluir este anime?')">
                        @csrf
                        @method('DELETE')
                        <button
                            class="g-red-600 text-gray-100 px-4 py-2 rounded-lg
           hover:bg-red-700 transition shadow font-semibold
           flex items-center gap-2">
                            🗑️ Excluir
                        </button>
                    </form>
                </div>
            </div>

            <p class="text-gray-700 text-lg leading-relaxed mb-6">
                {{ $anime->description }}
            </p>

            {{-- Média de avaliações --}}
            <div class="flex items-center gap-2 text-yellow-500 text-xl font-bold mb-4">
                ⭐ {{ number_format($anime->reviews->avg('rating'), 1) ?? '0' }}/5
                <span class="text-gray-600 text-sm font-normal">
                    ({{ $anime->reviews->count() }} avaliações)
                </span>
            </div>

        </div>
    </div>

    {{-- Seção de Reviews --}}
    <div class="bg-white rounded-3xl shadow-xl p-8 mb-10">

        <h2 class="text-3xl font-bold text-indigo-700 mb-6">
            💬 Reviews dos Fãs
        </h2>

        @forelse($anime->reviews as $review)
            <div class="border-b border-gray-200 pb-4 mb-4">

                <div class="flex justify-between items-center mb-1">
                    <strong class="text-gray-800 text-lg">
                        {{ $review->name }}
                    </strong>

                    <span class="text-yellow-500 font-bold">
                        ⭐ {{ $review->rating }}/5
                    </span>
                </div>

                <p class="text-gray-700">
                    {{ $review->comment }}
                </p>

            </div>
        @empty
            <p class="text-gray-500 italic">
                Nenhuma review ainda. Seja o primeiro a avaliar!
            </p>
        @endforelse

    </div>

    {{-- Formulário de Nova Review --}}
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h2 class="text-3xl font-bold text-indigo-700 mb-6">
            ✍️ Fazer Review
        </h2>

        <form action="{{ route('reviews.store', $anime->id) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">
                    Seu nome
                </label>
                <input type="text" name="name" required
                       class="w-full px-4 py-2 rounded-lg border border-indigo-300
                              text-gray-800 focus:ring focus:ring-indigo-200">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">
                    Nota (1 a 5)
                </label>
                <select name="rating" required
                        class="w-full px-4 py-2 rounded-lg border border-indigo-300
                               text-gray-800 focus:ring focus:ring-indigo-200">
                    <option value="">Selecione</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-1">
                    Comentário
                </label>
                <textarea name="comment" rows="4" required
                          class="w-full px-4 py-2 rounded-lg border border-indigo-300
                                 text-gray-800 focus:ring focus:ring-indigo-200"></textarea>
            </div>

            <button
                class="bg-indigo-600 text-yellow-300 px-8 py-3 rounded-full
           hover:bg-indigo-700 transition shadow-lg font-bold">
                ⭐ Enviar Review
            </button>
        </form>

    </div>

</div>
@endsection
