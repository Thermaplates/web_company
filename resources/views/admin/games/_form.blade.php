@if($errors->any())
    <div class="alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label>Judul</label>
    <input type="text" name="title" value="{{ old('title', $game->title ?? '') }}" required>
</div>

<div class="field">
    <label>Slug (opsional)</label>
    <input type="text" name="slug" value="{{ old('slug', $game->slug ?? '') }}">
</div>

<div class="field">
    <label>Deskripsi</label>
    <textarea name="description" rows="5" required>{{ old('description', $game->description ?? '') }}</textarea>
</div>

<div class="field">
    <label>Cover Image</label>
    <input type="file" name="cover_image" accept="image/*">
    @if(!empty($game?->cover_image))
        <img src="{{ asset('storage/' . $game->cover_image) }}" alt="Current cover" class="preview-image">
    @endif
</div>

<div class="field">
    <label>Status</label>
    <select name="status" required>
        <option value="development" @selected(old('status', $game->status ?? 'development') === 'development')>Development</option>
        <option value="released" @selected(old('status', $game->status ?? '') === 'released')>Released</option>
        <option value="coming_soon" @selected(old('status', $game->status ?? '') === 'coming_soon')>Coming Soon</option>
    </select>
</div>

<div class="field">
    <label>Release Date</label>
    <input type="date" name="release_date" value="{{ old('release_date', isset($game->release_date) ? $game->release_date->format('Y-m-d') : '') }}">
</div>

<div class="field">
    <label>Platform</label>
    <input type="text" name="platform" value="{{ old('platform', $game->platform ?? '') }}" placeholder="PC, Web, Mobile">
</div>

<div class="field">
    <label>Features (1 baris = 1 fitur)</label>
    <textarea name="features" rows="6" placeholder="Feature A&#10;Feature B">{{ old('features', isset($game) && is_array($game->features) ? implode(PHP_EOL, $game->features) : '') }}</textarea>
</div>

