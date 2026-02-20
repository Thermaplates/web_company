<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoryController extends Controller
{
    public function index()
    {
        $stories = Story::with('author')->latest()->paginate(15);

        return view('admin.stories.index', compact('stories'));
    }

    public function create()
    {
        $authors = TeamMember::orderBy('name')->get();

        return view('admin.stories.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $data = $this->prepareData($request, $validated);
        unset($data['featured_image']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('stories', 'public');
        }

        Story::create($data);

        return redirect()->route('admin.stories.index')->with('success', 'Story berhasil ditambahkan.');
    }

    public function edit(Story $story)
    {
        $authors = TeamMember::orderBy('name')->get();

        return view('admin.stories.edit', compact('story', 'authors'));
    }

    public function update(Request $request, Story $story)
    {
        $validated = $request->validate($this->rules($story));
        $data = $this->prepareData($request, $validated, $story);
        unset($data['featured_image']);

        if ($request->hasFile('featured_image')) {
            if ($story->featured_image && Storage::disk('public')->exists($story->featured_image)) {
                Storage::disk('public')->delete($story->featured_image);
            }

            $data['featured_image'] = $request->file('featured_image')->store('stories', 'public');
        }

        $story->update($data);

        return redirect()->route('admin.stories.index')->with('success', 'Story berhasil diperbarui.');
    }

    public function destroy(Story $story)
    {
        if ($story->featured_image && Storage::disk('public')->exists($story->featured_image)) {
            Storage::disk('public')->delete($story->featured_image);
        }

        $story->delete();

        return redirect()->route('admin.stories.index')->with('success', 'Story berhasil dihapus.');
    }

    private function rules(?Story $story = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('stories', 'slug')->ignore($story?->id),
            ],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'max:3072'],
            'author_id' => ['nullable', 'exists:team_members,id'],
            'category' => ['nullable', 'string', 'max:255'],
            'published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    private function prepareData(Request $request, array $validated, ?Story $story = null): array
    {
        $validated['slug'] = $this->buildUniqueSlug($validated['slug'] ?: $validated['title'], $story);
        $validated['published'] = $request->boolean('published');

        if ($validated['published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if (!$validated['published']) {
            $validated['published_at'] = null;
        }

        if (empty($validated['author_id'])) {
            $validated['author_id'] = null;
        }

        return $validated;
    }

    private function buildUniqueSlug(string $source, ?Story $story = null): string
    {
        $base = Str::slug($source) ?: 'story';
        $slug = $base;
        $counter = 2;

        while (
            Story::where('slug', $slug)
                ->when($story, fn ($query) => $query->where('id', '!=', $story->id))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
