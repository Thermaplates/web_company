@extends('layouts.app')

@section('title', 'Games - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Portfolio</span>
    <h1>Our Games</h1>
    <p>Explore the full collection of projects from concept to release.</p>
</section>

<section class="container">
    <div class="cards-grid">
        @forelse($games as $game)
        <div class="card">
            @if($game->cover_image)
            <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->title }}">
            @else
            <div class="cover-fallback">{{ $game->title }}</div>
            @endif

            <h3>{{ $game->title }}</h3>
            <div class="role">
                @switch($game->status)
                    @case('development')
                        In Development
                        @break
                    @case('released')
                        Released
                        @break
                    @case('coming_soon')
                        Coming Soon
                        @break
                    @default
                        {{ ucfirst(str_replace('_', ' ', $game->status)) }}
                @endswitch
            </div>
            @if($game->platform)
            <p class="meta-line">{{ $game->platform }}</p>
            @endif
            <p>{{ Str::limit($game->description, 120) }}</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('games.show', $game->slug) }}" class="btn">View Details</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No games available yet.</p>
        @endforelse
    </div>

    @if($games->hasPages())
    <div class="pagination">
        @if ($games->onFirstPage())
            <span style="opacity: 0.5; cursor: not-allowed;">Prev</span>
        @else
            <a href="{{ $games->previousPageUrl() }}">Prev</a>
        @endif

        @foreach ($games->getUrlRange(1, $games->lastPage()) as $page => $url)
            @if ($page == $games->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($games->hasMorePages())
            <a href="{{ $games->nextPageUrl() }}">Next</a>
        @else
            <span style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
    @endif
</section>
@endsection
