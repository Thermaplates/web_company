@extends('layouts.admin')

@section('title', 'Edit Story - Admin')

@section('content')
<div class="admin-header">
    <h1>Edit Story</h1>
    <a href="{{ route('admin.stories.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.stories.update', $story) }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.stories._form', ['story' => $story])
    <button type="submit" class="btn">Update</button>
</form>
@endsection

