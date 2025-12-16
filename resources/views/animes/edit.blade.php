@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold mb-6">
        Editar Anime
    </h1>

    <form method="POST"
          action="{{ route('animes.update', $anime) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Nome do Anime
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $anime->title) }}"
                   class="border rounded p-2 w-full"
                   required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Descrição
            </label>
            <textarea name="description"
                      rows="4"
                      class="border rounded p-2 w-full"
                      required>{{ old('description', $anime->description) }}</textarea>
        </div>

        @if($anime->image)
            <div class="mb-4">
                <p class="font-semibold mb-2">Imagem atual:</p>
                <img src="{{ asset('storage/'.$anime->image) }}"
                     class="h-40 rounded">
            </div>
        @endif

        <div class="mb-6">
            <label class="block font-semibold mb-1">
                Nova imagem (opcional)
            </label>
            <input type="file"
                   name="image"
                   accept="image/*"
                   class="border rounded p-2 w-full">
        </div>

        <div class="flex gap-4">
            <button class="px-4 py-2 border rounded">
                Atualizar
            </button>

            <a href="{{ route('animes.show', $anime) }}"
               class="px-4 py-2 border rounded">
                Cancelar
            </a>
        </div>
    </form>

</div>
@endsection
