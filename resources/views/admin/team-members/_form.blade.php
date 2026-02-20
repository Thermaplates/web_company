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
    <label>Nama</label>
    <input type="text" name="name" value="{{ old('name', $teamMember->name ?? '') }}" required>
</div>

<div class="field">
    <label>Username</label>
    <input type="text" name="username" value="{{ old('username', $teamMember->username ?? '') }}" required>
</div>

<div class="field">
    <label>Role</label>
    <input type="text" name="role" value="{{ old('role', $teamMember->role ?? '') }}" required>
</div>

<div class="field">
    <label>Deskripsi</label>
    <textarea name="description" rows="6" required>{{ old('description', $teamMember->description ?? '') }}</textarea>
</div>

<div class="field">
    <label>Foto Member</label>
    <input type="file" name="image_path" accept="image/*">
    @if(!empty($teamMember?->image_path))
        <img src="{{ asset('storage/' . $teamMember->image_path) }}" alt="Current photo" class="preview-image">
    @endif
</div>

<div class="field">
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $teamMember->email ?? '') }}">
</div>

<div class="field">
    <label>Portfolio URL</label>
    <input type="text" name="portfolio_url" value="{{ old('portfolio_url', $teamMember->portfolio_url ?? '') }}" placeholder="https://portfolio.com atau #">
</div>
