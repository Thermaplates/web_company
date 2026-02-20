@extends('layouts.admin')

@section('title', 'Admin Dashboard - Zero Brain Studio')

@section('content')
<div class="admin-header">
    <div>
        <h1>Admin Dashboard</h1>
        <p class="text-muted">Kelola semua konten website dari satu tempat.</p>
    </div>
</div>

<div class="admin-grid">
    <div class="stat-card">
        <h3>Games</h3>
        <strong>{{ $gamesCount }}</strong>
        <a href="{{ route('admin.games.index') }}" class="btn">Kelola Games</a>
    </div>
    <div class="stat-card">
        <h3>News</h3>
        <strong>{{ $newsCount }}</strong>
        <a href="{{ route('admin.news.index') }}" class="btn">Kelola News</a>
    </div>
    <div class="stat-card">
        <h3>Stories</h3>
        <strong>{{ $storiesCount }}</strong>
        <a href="{{ route('admin.stories.index') }}" class="btn">Kelola Stories</a>
    </div>
    <div class="stat-card">
        <h3>Team</h3>
        <strong>{{ $teamMembersCount }}</strong>
        <a href="{{ route('admin.team-members.index') }}" class="btn">Kelola Team</a>
    </div>
</div>

<div style="margin-bottom: 1rem;">
    <a href="{{ route('admin.settings.hero.edit') }}" class="btn">Atur Hero Home</a>
</div>

<div class="table-wrap" style="margin-bottom:1rem;">
    <h3 style="padding: 0.8rem 0.9rem;">Game Terbaru</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestGames as $game)
                <tr>
                    <td>{{ $game->title }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $game->status)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Belum ada game.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="table-wrap" style="margin-bottom:1rem;">
    <h3 style="padding: 0.8rem 0.9rem;">News Terbaru</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Publikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestNews as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->published ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Belum ada news.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="table-wrap">
    <h3 style="padding: 0.8rem 0.9rem;">Story Terbaru</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Publikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestStories as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->published ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Belum ada story.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

