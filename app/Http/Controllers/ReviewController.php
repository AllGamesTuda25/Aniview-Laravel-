<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Salvar uma nova review
     */
    public function store(Request $request, $animeId)
    {
        // Validação
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // Encontrar anime
        $anime = Anime::findOrFail($animeId);

        // Criar review
        $anime->reviews()->create([
            'name'    => $validated['name'],
            'rating'  => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('animes.show', $anime->id)
            ->with('success', 'Avaliação adicionada com sucesso!');
    }
}
