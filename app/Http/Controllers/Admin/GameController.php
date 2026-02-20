<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::latest()->paginate(15);

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $data = $this->prepareData($validated);
        unset($data['cover_image']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('games', 'public');
        }

        Game::create($data);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate($this->rules($game));
        $data = $this->prepareData($validated, $game);
        unset($data['cover_image']);

        if ($request->hasFile('cover_image')) {
            if ($game->cover_image && Storage::disk('public')->exists($game->cover_image)) {
                Storage::disk('public')->delete($game->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('games', 'public');
        }

        $game->update($data);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->cover_image && Storage::disk('public')->exists($game->cover_image)) {
            Storage::disk('public')->delete($game->cover_image);
        }

        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus.');
    }

    private function rules(?Game $game = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('games', 'slug')->ignore($game?->id),
            ],
            'description' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:3072'],
            'status' => ['required', Rule::in(['development', 'released', 'coming_soon'])],
            'release_date' => ['nullable', 'date'],
            'features' => ['nullable', 'string'],
            'platform' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function prepareData(array $validated, ?Game $game = null): array
    {
        $validated['slug'] = $this->buildUniqueSlug($validated['slug'] ?: $validated['title'], $game);
        $validated['features'] = collect(preg_split('/\r\n|\r|\n/', $validated['features'] ?? ''))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();

        if (empty($validated['release_date'])) {
            $validated['release_date'] = null;
        }

        return $validated;
    }

    private function buildUniqueSlug(string $source, ?Game $game = null): string
    {
        $base = Str::slug($source) ?: 'game';
        $slug = $base;
        $counter = 2;

        while (
            Game::where('slug', $slug)
                ->when($game, fn ($query) => $query->where('id', '!=', $game->id))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
