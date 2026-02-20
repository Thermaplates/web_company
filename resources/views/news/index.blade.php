@extends('layouts.app')

@section('title', 'News - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Journal</span>
    <h1>News & Updates</h1>
    <p>Latest announcements, releases, and progress highlights from the studio.</p>
</section>

<section class="container">
    <div class="cards-grid">
        @forelse($newsItems as $news)
        <div class="card">
            @if($news->featured_image)
            <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}">
            @else
            <div class="cover-fallback">{{ $news->title }}</div>
            @endif
            <h3>{{ $news->title }}</h3>
            <p class="meta-line">
                {{ $news->published_at ? $news->published_at->format('M d, Y') : now()->format('M d, Y') }}
                @if($news->author)
                | By {{ $news->author->name }}
                @endif
            </p>
            <p>{{ Str::limit(strip_tags($news->content), 120) }}</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('news.show', $news->slug) }}" class="btn">Read More</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No news available yet.</p>
        @endforelse
    </div>

    @if($newsItems->hasPages())
    <div class="pagination">
        @if ($newsItems->onFirstPage())
            <span style="opacity: 0.5; cursor: not-allowed;">Prev</span>
        @else
            <a href="{{ $newsItems->previousPageUrl() }}">Prev</a>
        @endif

        @foreach ($newsItems->getUrlRange(1, $newsItems->lastPage()) as $page => $url)
            @if ($page == $newsItems->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($newsItems->hasMorePages())
            <a href="{{ $newsItems->nextPageUrl() }}">Next</a>
        @else
            <span style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
    @endif
</section>
@endsection
