@extends('layouts.app')

@section('title', 'Home - Zero Brain Studio')

@section('content')
<section class="hero" @if($heroBackground) style="background: linear-gradient(180deg, rgba(6, 6, 6, 0.7) 0%, rgba(6, 6, 6, 0.88) 100%), url('{{ asset('storage/' . $heroBackground) }}') center center / cover no-repeat;" @endif>
    <span class="hero-kicker">{{ $heroKicker }}</span>
    <h1>{{ $heroTitle }}</h1>
    <p>{{ $heroSubtitle }}</p>
</section>

<section class="container">
    <h2>Featured Games</h2>
    <p class="subtitle">A curated selection of projects currently in focus.</p>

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
            <p>{{ Str::limit($game->description, 100) }}</p>

            <div style="margin-top: 1rem;">
                <a href="{{ route('games.show', $game->slug) }}" class="btn">Explore Project</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No games available yet.</p>
        @endforelse
    </div>

    <div style="text-align: center; margin-top: 2.4rem;">
        <a href="{{ route('games.index') }}" class="btn btn-secondary">View All Games</a>
    </div>
</section>

<section class="container">
    <h2>Core Team</h2>
    <p class="subtitle">The people building the studio vision.</p>

    <div class="cards-grid">
        @forelse($teamMembers as $member)
        <div class="card">
            @if($member->image_path)
            <img src="{{ asset('storage/' . $member->image_path) }}" alt="{{ $member->name }}" style="height: 120px; width: 120px; border-radius: 50%; margin: 0 auto 1rem; display: block;">
            @else
            <div class="avatar-fallback">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
            @endif

            <h3>{{ $member->name }}</h3>
            @if($member->username)
            <p class="meta-line">{{ $member->username }}</p>
            @endif
            <div class="role">{{ $member->role }}</div>
            <p>{{ Str::limit($member->description, 100) }}</p>

            @if($member->portfolio_url && $member->portfolio_url !== '#')
            <div style="margin-top: 1rem;">
                <a href="{{ $member->portfolio_url }}" class="btn btn-secondary" target="_blank">Portfolio</a>
            </div>
            @endif
        </div>
        @empty
        <p class="empty-state">No team members yet.</p>
        @endforelse
    </div>
</section>

<section class="container">
    <h2>Latest News</h2>
    <p class="subtitle">Recent announcements and studio updates.</p>

    <div class="cards-grid">
        @forelse($newsItems as $item)
        <div class="card">
            @if($item->featured_image)
            <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}">
            @else
            <div class="cover-fallback">{{ $item->title }}</div>
            @endif
            <h3>{{ $item->title }}</h3>
            <p class="meta-line">{{ $item->published_at ? $item->published_at->format('M d, Y') : now()->format('M d, Y') }}</p>
            <p>{{ Str::limit(strip_tags($item->content), 120) }}</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('news.show', $item->slug) }}" class="btn">Read More</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No news available yet.</p>
        @endforelse
    </div>

    <div style="text-align: center; margin-top: 2.4rem;">
        <a href="{{ route('news.index') }}" class="btn btn-secondary">Browse All News</a>
    </div>
</section>

<section class="container">
    <h2>Latest Stories</h2>
    <p class="subtitle">Behind the scenes from our creative process.</p>

    <div class="cards-grid">
        @forelse($stories as $item)
        <div class="card">
            @if($item->featured_image)
            <img src="{{ asset('storage/' . $item->featured_image) }}" alt="{{ $item->title }}">
            @else
            <div class="cover-fallback">{{ $item->title }}</div>
            @endif
            <h3>{{ $item->title }}</h3>
            @if($item->category)
            <div class="role">{{ $item->category }}</div>
            @endif
            <p>{{ Str::limit(strip_tags($item->content), 120) }}</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('stories.show', $item->slug) }}" class="btn">Read Story</a>
            </div>
        </div>
        @empty
        <p class="empty-state">No stories available yet.</p>
        @endforelse
    </div>

    <div style="text-align: center; margin-top: 2.4rem;">
        <a href="{{ route('stories.index') }}" class="btn btn-secondary">Browse All Stories</a>
    </div>
</section>

<style>
    .hero h1 {
        animation: slideInDown 0.8s ease-out;
    }

    .hero p {
        animation: slideInUp 0.8s ease-out 0.2s both;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
