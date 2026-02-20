# Content Management Guide - Zero Brain Studio

Panduan lengkap untuk mengelola content website Zero Brain Studio melalui database.

## 🎯 Quick Start - Manage Content

### Menggunakan Laravel Tinker

Tinker adalah interactive PHP shell untuk Laravel. Jalankan:

```bash
php artisan tinker
```

## 👥 Mengelola Team Members

### Menambah Team Member
```php
\App\Models\TeamMember::create([
    'name' => 'Nama Lengkap',
    'username' => 'username_game',
    'role' => 'Posisi/Role',  // Contoh: Sound Designer, Art Director, etc
    'description' => 'Deskripsi panjang tentang role dan kontribusi...',
    'image_path' => 'uploads/team/photo.jpg',  // Opsional
    'email' => 'email@zerobrain.studio',
    'portfolio_url' => 'https://portfolio-link.com'
]);
```

### Melihat Semua Team Members
```php
\App\Models\TeamMember::all();
```

### Update Team Member
```php
$member = \App\Models\TeamMember::find(1);
$member->update(['role' => 'New Role', 'description' => 'New description']);
```

### Hapus Team Member
```php
\App\Models\TeamMember::find(1)->delete();
```

## 🎮 Mengelola Games

### Menambah Game Baru
```php
\App\Models\Game::create([
    'title' => 'Nama Game',
    'slug' => 'nama-game',  // URL-friendly, gunakan lowercase & dash
    'description' => 'Deskripsi singkat tentang game...',
    'cover_image' => 'uploads/games/cover.jpg',
    'status' => 'development',  // development, released, coming_soon
    'platform' => 'PC, Web',  // Platform tempat game tersedia
    'release_date' => '2026-12-31',  // Opsional, format: YYYY-MM-DD
    'features' => json_encode([
        'Feature 1',
        'Feature 2',
        'Feature 3'
    ])
]);
```

### Status Options
- `development` - Sedang dalam pengembangan
- `released` - Sudah dirilis
- `coming_soon` - Akan segera dirilis

### Melihat Semua Games
```php
\App\Models\Game::all();
```

### Update Game
```php
$game = \App\Models\Game::where('slug', 'game-slug')->first();
$game->update([
    'status' => 'released',
    'release_date' => now()
]);
```

## 📰 Mengelola News

### Menambah News
```php
\App\Models\News::create([
    'title' => 'Judul News',
    'slug' => 'judul-news',
    'content' => '<p>Konten news bisa berisi HTML tags...</p>',
    'featured_image' => 'uploads/news/image.jpg',
    'author_id' => 1,  // ID dari TeamMember
    'published' => true,
    'published_at' => now()
]);
```

### Melihat Semua Published News
```php
\App\Models\News::where('published', true)->latest('published_at')->get();
```

### Update News
```php
$news = \App\Models\News::where('slug', 'news-slug')->first();
$news->update(['published' => false]);  // Unpublish news
```

## 📖 Mengelola Stories

### Menambah Story
```php
\App\Models\Story::create([
    'title' => 'Judul Story',
    'slug' => 'judul-story',
    'content' => '<p>Cerita lengkap tentang behind the scenes, milestone, etc...</p>',
    'featured_image' => 'uploads/stories/image.jpg',
    'author_id' => 1,  // ID TeamMember yang menulis
    'category' => 'Behind the Scenes',  // Kategori story
    'published' => true,
    'published_at' => now()
]);
```

### Category Options
- `Behind the Scenes` - Cerita di balik layar
- `Milestone` - Pencapaian penting
- `Tutorial` - Tutorial/panduan
- `Development` - Update pengembangan
- `Community` - Komunitas/fan creations

### Melihat Stories by Category
```php
\App\Models\Story::where('category', 'Behind the Scenes')->get();
```

## 🖼️ Upload Images

Untuk upload images, pastikan:

1. Folder `storage/app/public/uploads/` ada
2. Jalankan: `php artisan storage:link` (jika belum)
3. Upload ke folder tersebut
4. Reference path sebagai: `uploads/folder/filename.jpg`

Struktur folder recommendation:
```
storage/app/public/uploads/
├── team/           # Foto team members
├── games/          # Cover games
├── news/           # Featured images untuk news
└── stories/        # Featured images untuk stories
```

## 📊 Database Queries Berguna

### Hitung total content
```php
echo "Team: " . \App\Models\TeamMember::count() . "\n";
echo "Games: " . \App\Models\Game::count() . "\n";
echo "News: " . \App\Models\News::where('published', true)->count() . "\n";
echo "Stories: " . \App\Models\Story::where('published', true)->count();
```

### Cari content by keyword
```php
\App\Models\Game::where('title', 'like', '%Project%')->get();
\App\Models\News::where('content', 'like', '%launch%')->get();
```

### Delete all games
```php
\App\Models\Game::truncate();
```

### Reset data ke seed
```bash
php artisan migrate:fresh --seed
```

## 🔗 Model Relationships

### TeamMember bisa punya banyak News & Stories
```php
$member = \App\Models\TeamMember::find(1);
$member->news;      // Semua news yang di-author
$member->stories;   // Semua stories yang di-author
```

### News punya satu Author (TeamMember)
```php
$news = \App\Models\News::find(1);
$news->author;      // Data author
```

### Story punya satu Author (TeamMember)
```php
$story = \App\Models\Story::find(1);
$story->author;     // Data author
```

## 💡 Tips

1. **Slug**: Selalu gunakan lowercase dan dash('-') untuk slug. Contoh: `my-game-title`
2. **Featured Images**: Gunakan format .jpg atau .png, max 5MB
3. **HTML Content**: Bisa gunakan HTML tags di content news & stories
4. **Published_at**: Otomatis set ke `now()` jika tidak di-specify
5. **JSON Fields**: `features` di Games harus format JSON array

## ❌ Common Errors & Solutions

### Error: "Unknown database"
```
Solution: Pastikan database 'laravel' atau 'website' sudah created
$ php artisan migrate:fresh --seed
```

### Error: "SQLSTATE[HY000]" saat tinker
```
Solution: Pastikan MySQL service running di Laragon
```

### Image tidak tampil
```
Solution: 
1. Pastikan storage:link sudah di-run
2. Check folder storage/app/public/uploads/ ada
3. Check path di database sesuai
```

## 🎓 Example Workflow

### Menambah Game Baru + Team Assignment

```bash
php artisan tinker
```

```php
// Cari Art Director untuk assignment
$designer = \App\Models\TeamMember::where('role', 'Art Director')->first();

// Tambah game baru
$game = \App\Models\Game::create([
    'title' => 'Forest Adventure',
    'slug' => 'forest-adventure',
    'description' => 'Petualangan di hutan misterius dengan grafis pixel art yang indah.',
    'status' => 'development',
    'platform' => 'PC, Web, Mobile',
    'features' => json_encode([
        'Pixel art style yang nostalgic',
        'Puzzle solving mechanics',
        'Beautiful soundtrack',
        'Multiple endings'
    ])
]);

// Assign news tentang game
\App\Models\News::create([
    'title' => 'Announcing Forest Adventure',
    'slug' => 'announcing-forest-adventure',
    'content' => '<p>Kami dengan bangga mengumumkan project baru kami: Forest Adventure...</p>',
    'author_id' => $designer->id,
    'published' => true,
    'published_at' => now()
]);

exit;  // Keluar dari tinker
```

Sekarang buka website dan lihat game baru + news muncul di homepage!

---

**Need help?** Pastikan sudah read Laravel documentation: https://laravel.com/docs/11/eloquent
