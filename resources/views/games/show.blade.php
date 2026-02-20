@extends('layouts.app')

@section('title', $game->title . ' - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">Game Detail</span>
    <h1>{{ $game->title }}</h1>
    <p>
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
        @if($game->platform)
            | {{ $game->platform }}
        @endif
    </p>
</section>

<section class="container">
    <div class="detail-shell">
        @if($game->cover_image)
        <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->title }}" class="detail-cover">
        @endif

        <h2 style="font-size: 2rem; text-align: left; margin-bottom: 0.8rem;">{{ $game->title }}</h2>

        @if($game->release_date)
        <p class="meta-line"><strong>Release Date:</strong> {{ $game->release_date->format('F d, Y') }}</p>
        @endif

        <div class="content-panel">
            <h3 style="margin-bottom: 0.7rem;">About This Game</h3>
            <p style="line-height: 1.8;">{{ $game->description }}</p>
        </div>

        @if($game->features)
        <h3 style="margin: 1.8rem 0 0.5rem;">Features</h3>
        <div class="feature-grid">
            @foreach(is_array($game->features) ? $game->features : json_decode($game->features) as $feature)
            <div class="feature-item">{{ $feature }}</div>
            @endforeach
        </div>
        @endif

        <div style="margin-top: 2.3rem; padding-top: 1.8rem; border-top: 1px solid var(--line);">
            <a href="{{ route('games.index') }}" class="btn btn-secondary">Back to Games</a>
        </div>
    </div>
</section>
@endsection
