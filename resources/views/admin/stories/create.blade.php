@extends('layouts.admin')

@section('title', 'Tambah Story - Admin')

@section('content')
<div class="admin-header">
    <h1>Tambah Story</h1>
    <a href="{{ route('admin.stories.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.stories.store') }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @include('admin.stories._form')
    <button type="submit" class="btn">Simpan</button>
</form>
@endsection

