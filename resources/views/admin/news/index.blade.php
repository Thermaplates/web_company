@extends('layouts.admin')

@section('title', 'Admin News - Zero Brain Studio')

@section('content')
<div class="admin-header">
    <div>
        <h1>Kelola News</h1>
        <p class="text-muted">Tambah, edit, dan hapus berita website.</p>
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn">+ Tambah News</a>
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
                <th>Author</th>
                <th>Published</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($newsItems as $news)
                <tr>
                    <td>{{ $news->title }}</td>
                    <td>{{ $news->slug }}</td>
                    <td>{{ $news->author->name ?? '-' }}</td>
                    <td>{{ $news->published ? 'Ya' : 'Tidak' }}</td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('admin.news.destroy', $news) }}" method="POST" onsubmit="return confirm('Hapus news ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data news.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($newsItems->hasPages())
    <div class="pagination">
        @if ($newsItems->onFirstPage())
            <span style="opacity: 0.5; cursor: not-allowed;">Prev</span>
        @else
            <a href="{{ $newsItems->previousPageUrl() }}">Prev</a>
        @endif

        @foreach ($newsItems->getUrlRange(1, $newsItems->lastPage()) as $page => $url)
            @if ($page == $newsItems->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($newsItems->hasMorePages())
            <a href="{{ $newsItems->nextPageUrl() }}">Next</a>
        @else
            <span style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
@endif
@endsection

