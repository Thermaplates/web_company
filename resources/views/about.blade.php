@extends('layouts.app')

@section('title', 'About - Zero Brain Studio')

@section('content')
<section class="hero">
    <span class="hero-kicker">About Us</span>
    <h1>Meet The Creators</h1>
    <p>A focused team of makers shaping interactive products with detail and discipline.</p>
</section>

<section class="container">
    <p class="subtitle" style="margin-bottom: 2.6rem;">
        We are game developers, artists, and designers collaborating to create premium indie experiences.
    </p>

    <div class="cards-grid" style="grid-template-columns: repeat(4, 1fr);">
        @forelse($teamMembers as $member)
        <div class="card" style="text-align: center;">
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
            <p>{{ $member->description }}</p>

            @if($member->email)
            <p style="margin-top: 1rem; font-size: 0.8rem;">
                <a href="mailto:{{ $member->email }}" style="color: var(--text); text-decoration: none; border-bottom: 1px solid var(--line-strong);">
                    {{ $member->email }}
                </a>
            </p>
            @endif

            @if($member->portfolio_url && $member->portfolio_url !== '#')
            <div style="margin-top: 1rem;">
                <a href="{{ $member->portfolio_url }}" class="btn btn-secondary" target="_blank">Portfolio</a>
            </div>
            @endif
        </div>
        @empty
        <p class="empty-state">No team members yet. Please check again soon.</p>
        @endforelse
    </div>
</section>

<style>
    @media (max-width: 1200px) {
        .cards-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }

    @media (max-width: 768px) {
        .cards-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 520px) {
        .cards-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
