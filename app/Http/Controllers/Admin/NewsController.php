<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function index()
    {
        $newsItems = News::with('author')->latest()->paginate(15);

        return view('admin.news.index', compact('newsItems'));
    }

    public function create()
    {
        $authors = TeamMember::orderBy('name')->get();

        return view('admin.news.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $data = $this->prepareData($request, $validated);
        unset($data['featured_image']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'News berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        $authors = TeamMember::orderBy('name')->get();

        return view('admin.news.edit', compact('news', 'authors'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate($this->rules($news));
        $data = $this->prepareData($request, $validated, $news);
        unset($data['featured_image']);

        if ($request->hasFile('featured_image')) {
            if ($news->featured_image && Storage::disk('public')->exists($news->featured_image)) {
                Storage::disk('public')->delete($news->featured_image);
            }

            $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'News berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->featured_image && Storage::disk('public')->exists($news->featured_image)) {
            Storage::disk('public')->delete($news->featured_image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'News berhasil dihapus.');
    }

    private function rules(?News $news = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('news', 'slug')->ignore($news?->id),
            ],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'max:3072'],
            'author_id' => ['nullable', 'exists:team_members,id'],
            'published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    private function prepareData(Request $request, array $validated, ?News $news = null): array
    {
        $validated['slug'] = $this->buildUniqueSlug($validated['slug'] ?: $validated['title'], $news);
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

    private function buildUniqueSlug(string $source, ?News $news = null): string
    {
        $base = Str::slug($source) ?: 'news';
        $slug = $base;
        $counter = 2;

        while (
            News::where('slug', $slug)
                ->when($news, fn ($query) => $query->where('id', '!=', $news->id))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
