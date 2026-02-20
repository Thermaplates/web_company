@extends('layouts.app')

@section('title', 'Stories - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Studio Notes</span>
    <h1>Our Stories</h1>
    <p>Behind the scenes, milestones, and creative process from each phase.</p>
</section>

<section class="container">
    <div class="cards-grid">
        @forelse($stories as $story)
        <div class="card">
            @if($story->featured_image)
            <img src="{{ asset('storage/' . $story->featured_image) }}" alt="{{ $story->title }}">
            @else
            <div class="cover-fallback">{{ $story->title }}</div>
            @endif
            <h3>{{ $story->title }}</h3>
            @if($story->category)
            <div class="role">{{ $story->category }}</div>
            @endif
            <p class="meta-line">
                {{ $story->published_at ? $story->published_at->format('M d, Y') : now()->format('M d, Y') }}
                @if($story->author)
                | By {{ $story->author->name }}
                @endif
            </p>
            <p>{{ Str::limit(strip_tags($story->content), 120) }}</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('stories.show', $story->slug) }}" class="btn">Read Story</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No stories available yet.</p>
        @endforelse
    </div>

    @if($stories->hasPages())
    <div class="pagination">
        @if ($stories->onFirstPage())
            <span style="opacity: 0.5; cursor: not-allowed;">Prev</span>
        @else
            <a href="{{ $stories->previousPageUrl() }}">Prev</a>
        @endif

        @foreach ($stories->getUrlRange(1, $stories->lastPage()) as $page => $url)
            @if ($page == $stories->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($stories->hasMorePages())
            <a href="{{ $stories->nextPageUrl() }}">Next</a>
        @else
            <span style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
    @endif
</section>
@endsection
