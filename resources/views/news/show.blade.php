@extends('layouts.app')

@section('title', $news->title . ' - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Article</span>
    <h1>{{ $news->title }}</h1>
    <p>
        {{ $news->published_at ? $news->published_at->format('F d, Y') : now()->format('F d, Y') }}
        @if($news->author)
        | By {{ $news->author->name }}
        @endif
    </p>
</section>

<section class="container">
    <div class="detail-shell">
        @if($news->featured_image)
        <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}" class="detail-cover">
        @endif

        <div class="content-panel" style="margin-bottom: 1.6rem;">
            <p class="meta-line" style="margin: 0;">
                First published {{ $news->created_at ? $news->created_at->format('M d, Y') : 'recently' }}
            </p>
        </div>

        <div class="content-prose">
            {!! $news->content !!}
        </div>

        @if($news->author)
        <div style="margin-top: 2.8rem; padding-top: 2rem; border-top: 1px solid var(--line);">
            <h4>About the Author</h4>
            <div class="author-box">
                @if($news->author->image_path)
                <img src="{{ asset('storage/' . $news->author->image_path) }}" alt="{{ $news->author->name }}">
                @endif
                <div>
                    <h5 style="margin: 0 0 0.35rem 0; font-size: 1.1rem;">{{ $news->author->name }}</h5>
                    <p class="meta-line" style="margin-bottom: 0.4rem;">{{ $news->author->role }}</p>
                    <p style="margin: 0; color: var(--text-muted);">{{ Str::limit($news->author->description, 120) }}</p>
                </div>
            </div>
        </div>
        @endif

        <div style="margin-top: 2rem;">
            <a href="{{ route('news.index') }}" class="btn btn-secondary">Back to News</a>
        </div>
    </div>
</section>
@endsection
