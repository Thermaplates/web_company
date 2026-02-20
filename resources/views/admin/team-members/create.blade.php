@extends('layouts.admin')

@section('title', 'Tambah Team Member - Admin')

@section('content')
<div class="admin-header">
    <h1>Tambah Team Member</h1>
    <a href="{{ route('admin.team-members.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.team-members.store') }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @include('admin.team-members._form')
    <button type="submit" class="btn">Simpan</button>
</form>
@endsection

