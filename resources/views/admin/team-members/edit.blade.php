@extends('layouts.admin')

@section('title', 'Edit Team Member - Admin')

@section('content')
<div class="admin-header">
    <h1>Edit Team Member</h1>
    <a href="{{ route('admin.team-members.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<form action="{{ route('admin.team-members.update', $teamMember) }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.team-members._form', ['teamMember' => $teamMember])
    <button type="submit" class="btn">Update</button>
</form>
@endsection

