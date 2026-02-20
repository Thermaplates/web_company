@extends('layouts.admin')

@section('title', 'Admin Games - Zero Brain Studio')

@section('content')
<div class="admin-header">
    <div>
        <h1>Kelola Games</h1>
        <p class="text-muted">Tambah, edit, dan hapus data game.</p>
    </div>
    <a href="{{ route('admin.games.create') }}" class="btn">+ Tambah Game</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Platform</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $game)
                <tr>
                    <td>{{ $game->title }}</td>
                    <td>{{ $game->slug }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $game->status)) }}</td>
                    <td>{{ $game->platform ?? '-' }}</td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('admin.games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus game ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data game.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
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
@endsection

