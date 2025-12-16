<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimeController extends Controller
{
    public function index()
    {
        $animes = Anime::latest()->get();
        return view('animes.index', compact('animes'));
    }

    public function create()
    {
        return view('animes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('title', 'description');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('animes', 'public');
        }

        Anime::create($data);

        return redirect()->route('animes.index')
            ->with('success', 'Anime adicionado com sucesso!');
    }

    public function show(Anime $anime)
    {
        return view('animes.show', compact('anime'));
    }

    public function edit(Anime $anime)
    {
        return view('animes.edit', compact('anime'));
    }

    public function update(Request $request, Anime $anime)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'description');

        if ($request->hasFile('image')) {
            if ($anime->image) {
                Storage::disk('public')->delete($anime->image);
            }
            $data['image'] = $request->file('image')->store('animes', 'public');
        }

        $anime->update($data);

        return redirect()->route('animes.show', $anime)
            ->with('success', 'Anime atualizado!');
    }

    public function destroy(Anime $anime)
    {
        if ($anime->image) {
            Storage::disk('public')->delete($anime->image);
        }

        $anime->delete();

        return redirect()
            ->route('animes.index')
            ->with('success', 'Anime removido!');
    }
}
