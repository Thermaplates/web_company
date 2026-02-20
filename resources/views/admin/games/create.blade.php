@extends('layouts.admin')

@section('title', 'Tambah Game - Admin')

@section('content')
<div class="admin-header">
    <h1>Tambah Game</h1>
    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.games.store') }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @include('admin.games._form')
    <button type="submit" class="btn">Simpan</button>
</form>
@endsection

