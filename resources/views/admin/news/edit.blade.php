@extends('layouts.admin')

@section('title', 'Edit News - Admin')

@section('content')
<div class="admin-header">
    <h1>Edit News</h1>
    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.news.update', $news) }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.news._form', ['news' => $news])
    <button type="submit" class="btn">Update</button>
</form>
@endsection

