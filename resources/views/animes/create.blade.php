@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 py-16 px-6">

    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl p-10">

        {{-- TÍTULO --}}
        <h1 class="text-2xl font-bold text-indigo-700 mb-6 flex items-center gap-2">
            ⭐ Adicionar Novo Anime
        </h1>

        {{-- FORM --}}
        <form action="{{ route('animes.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            {{-- TÍTULO --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    Nome do Anime
                </label>
                <input
                    type="text"
                    name="title"
                    required
                    placeholder="Ex: Attack on Titan"
                    class="w-full rounded-xl border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500
                           text-gray-700"
                >
            </div>

            {{-- DESCRIÇÃO --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    Descrição
                </label>
                <textarea
                    name="description"
                    rows="4"
                    required
                    placeholder="Fale um pouco sobre o anime..."
                    class="w-full rounded-xl border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500
                           text-gray-700"
                ></textarea>
            </div>

            {{-- IMAGEM --}}
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    Imagem do Anime
                </label>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    class="block w-full text-gray-600
                           file:bg-indigo-100 file:border-0
                           file:px-4 file:py-2
                           file:rounded-full
                           file:text-indigo-700
                           hover:file:bg-indigo-200
                           cursor-pointer"
                >
            </div>

            {{-- BOTÕES --}}
            <div class="flex justify-between items-center pt-4">

                <a href="{{ route('animes.index') }}"
                   class="text-gray-600 hover:text-indigo-600 font-semibold">
                    ← Voltar
                </a>

                <button
                    type="submit"
                    class="bg-indigo-600 text-yellow-300
                           px-8 py-3 rounded-full
                           hover:bg-indigo-700 transition
                           shadow-lg font-bold">
                    💾 Salvar Anime
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
