@extends('layouts.admin')

@section('title', 'Admin Team - Zero Brain Studio')

@section('content')
<div class="admin-header">
    <div>
        <h1>Kelola Team</h1>
        <p class="text-muted">Tambah, edit, dan hapus anggota tim.</p>
    </div>
    <a href="{{ route('admin.team-members.create') }}" class="btn">+ Tambah Member</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teamMembers as $teamMember)
                <tr>
                    <td>{{ $teamMember->name }}</td>
                    <td>{{ $teamMember->username }}</td>
                    <td>{{ $teamMember->role }}</td>
                    <td>{{ $teamMember->email ?? '-' }}</td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.team-members.edit', $teamMember) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('admin.team-members.destroy', $teamMember) }}" method="POST" onsubmit="return confirm('Hapus member ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data team.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($teamMembers->hasPages())
    <div class="pagination">
        @if ($teamMembers->onFirstPage())
            <span style="opacity: 0.5; cursor: not-allowed;">Prev</span>
        @else
            <a href="{{ $teamMembers->previousPageUrl() }}">Prev</a>
        @endif

        @foreach ($teamMembers->getUrlRange(1, $teamMembers->lastPage()) as $page => $url)
            @if ($page == $teamMembers->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($teamMembers->hasMorePages())
            <a href="{{ $teamMembers->nextPageUrl() }}">Next</a>
        @else
            <span style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
@endif
@endsection

