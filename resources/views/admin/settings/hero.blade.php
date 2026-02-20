@extends('layouts.admin')

@section('title', 'Hero Settings - Admin')

@section('content')
<div class="admin-header">
    <div>
        <h1>Hero Settings</h1>
        <p class="text-muted">Atur konten hero di halaman home.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.settings.hero.update') }}" method="POST" class="form-panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="field">
        <label>Hero Kicker</label>
        <input type="text" name="home_hero_kicker" value="{{ old('home_hero_kicker', $heroKicker) }}" required>
    </div>

    <div class="field">
        <label>Hero Title</label>
        <input type="text" name="home_hero_title" value="{{ old('home_hero_title', $heroTitle) }}" required>
    </div>

    <div class="field">
        <label>Hero Subtitle</label>
        <textarea name="home_hero_subtitle" rows="4" required>{{ old('home_hero_subtitle', $heroSubtitle) }}</textarea>
    </div>

    <div class="field">
        <label>Hero Background</label>
        <input type="file" name="home_hero_background" accept="image/*">
        @if($heroBackground)
            <img src="{{ asset('storage/' . $heroBackground) }}" alt="Hero background" class="preview-image">
        @endif
    </div>

    <div class="field">
        <label>Navbar Mini Logo</label>
        <input type="file" name="navbar_mini_logo" accept="image/*">
        @if($navbarMiniLogo)
            <img src="{{ asset('storage/' . $navbarMiniLogo) }}" alt="Navbar mini logo" class="preview-image">
        @endif
        <small>Logo kecil di samping judul navbar publik.</small>
    </div>

    <button type="submit" class="btn">Simpan Pengaturan</button>
</form>
@endsection
