@extends('layouts.admin')

@section('title', 'Admin Stories - Zero Brain Studio')

@section('content')
<div class="admin-header">
    <div>
        <h1>Kelola Stories</h1>
        <p class="text-muted">Tambah, edit, dan hapus cerita website.</p>
    </div>
    <a href="{{ route('admin.stories.create') }}" class="btn">+ Tambah Story</a>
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
                <th>Kategori</th>
                <th>Published</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stories as $story)
                <tr>
                    <td>{{ $story->title }}</td>
                    <td>{{ $story->slug }}</td>
                    <td>{{ $story->category ?: '-' }}</td>
                    <td>{{ $story->published ? 'Ya' : 'Tidak' }}</td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.stories.edit', $story) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('admin.stories.destroy', $story) }}" method="POST" onsubmit="return confirm('Hapus story ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data story.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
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
@endsection

