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
    <input type="text" name="title" value="{{ old('title', $news->title ?? '') }}" required>
</div>

<div class="field">
    <label>Slug (opsional)</label>
    <input type="text" name="slug" value="{{ old('slug', $news->slug ?? '') }}">
</div>

<div class="field">
    <label>Isi News</label>
    <textarea name="content" rows="8" required>{{ old('content', $news->content ?? '') }}</textarea>
</div>

<div class="field">
    <label>Featured Image</label>
    <input type="file" name="featured_image" accept="image/*">
    @if(!empty($news?->featured_image))
        <img src="{{ asset('storage/' . $news->featured_image) }}" alt="Current image" class="preview-image">
    @endif
</div>

<div class="field">
    <label>Author</label>
    <select name="author_id">
        <option value="">- Pilih Author -</option>
        @foreach($authors as $author)
            <option value="{{ $author->id }}" @selected((string) old('author_id', $news->author_id ?? '') === (string) $author->id)>
                {{ $author->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="field checkbox-row">
    <label>
        <input type="checkbox" name="published" value="1" @checked(old('published', $news->published ?? true))>
        Published
    </label>
</div>

<div class="field">
    <label>Tanggal Publish</label>
    <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($news->published_at) ? $news->published_at->format('Y-m-d\TH:i') : '') }}">
    <small class="helper">Kosongkan untuk memakai waktu saat ini ketika published aktif.</small>
</div>

