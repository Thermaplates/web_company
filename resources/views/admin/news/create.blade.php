@extends('layouts.admin')

@section('title', 'Tambah News - Admin')

@section('content')
<div class="admin-header">
    <h1>Tambah News</h1>
    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.news.store') }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @include('admin.news._form')
    <button type="submit" class="btn">Simpan</button>
</form>
@endsection

