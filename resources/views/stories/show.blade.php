@extends('layouts.app')

@section('title', $story->title . ' - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Story</span>
    <h1>{{ $story->title }}</h1>
    <p>
        @if($story->category)
        {{ $story->category }} |
        @endif
        {{ $story->published_at ? $story->published_at->format('F d, Y') : now()->format('F d, Y') }}
        @if($story->author)
        | By {{ $story->author->name }}
        @endif
    </p>
</section>

<section class="container">
    <div class="detail-shell">
        @if($story->featured_image)
        <img src="{{ asset('storage/' . $story->featured_image) }}" alt="{{ $story->title }}" class="detail-cover">
        @endif

        <div class="content-prose">
            {!! $story->content !!}
        </div>

        @if($story->author)
        <div style="margin-top: 2.8rem; padding-top: 2rem; border-top: 1px solid var(--line);">
            <h4>About the Author</h4>
            <div class="author-box">
                @if($story->author->image_path)
                <img src="{{ asset('storage/' . $story->author->image_path) }}" alt="{{ $story->author->name }}">
                @endif
                <div>
                    <h5 style="margin: 0 0 0.35rem 0; font-size: 1.1rem;">{{ $story->author->name }}</h5>
                    <p class="meta-line" style="margin-bottom: 0.4rem;">{{ $story->author->role }}</p>
                    <p style="margin: 0; color: var(--text-muted);">{{ Str::limit($story->author->description, 120) }}</p>
                </div>
            </div>
        </div>
        @endif

        <div style="margin-top: 2rem;">
            <a href="{{ route('stories.index') }}" class="btn btn-secondary">Back to Stories</a>
        </div>
    </div>
</section>
@endsection
