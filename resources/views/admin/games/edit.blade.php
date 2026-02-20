@extends('layouts.admin')

@section('title', 'Edit Game - Admin')

@section('content')
<div class="admin-header">
    <h1>Edit Game</h1>
    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.games.update', $game) }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.games._form', ['game' => $game])
    <button type="submit" class="btn">Update</button>
</form>
@endsection

