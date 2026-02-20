# Zero Brain Studio - Company Profile Website

Website company profile responsif untuk indie game development studio "Zero Brain Studio" yang dibangun dengan Laravel dan styled sesuai referensi design.

## 🎮 Fitur

- **Homepage Dinamis**: Menampilkan latest games, team members, dan quick news dari database
- **Meet The Creators**: Halaman "About" yang menampilkan profil tim dengan layout grid responsif
- **Games Showcase**: Halaman daftar games dengan pagination
- **News Section**: Blog/news dengan author dan featured image
- **Stories**: Behind the scenes dan milestones dari studio
- **Responsive Design**: Layout yang responsive untuk semua device
- **Dark Theme**: Design yang elegan dengan tema gelap dan aksen warna merah

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php       # Homepage
│   │   ├── AboutController.php      # Meet The Creators
│   │   ├── GameController.php       # Games listing & detail
│   │   ├── NewsController.php       # News listing & detail
│   │   └── StoryController.php      # Stories listing & detail
├── Models/
│   ├── TeamMember.php      # Model untuk anggota tim
│   ├── Game.php            # Model untuk game
│   ├── News.php            # Model untuk news
│   └── Story.php           # Model untuk stories

database/
├── migrations/
│   ├── *_create_team_members_table.php
│   ├── *_create_games_table.php
│   ├── *_create_news_table.php
│   └── *_create_stories_table.php
└── seeders/
    └── DatabaseSeeder.php  # Sample data

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php           # Main layout dengan navbar & footer
    ├── home.blade.php              # Homepage
    ├── about.blade.php             # Meet The Creators
    └── games/
    │   ├── index.blade.php         # Games listing
    │   └── show.blade.php          # Game detail
    ├── news/
    │   ├── index.blade.php         # News listing
    │   └── show.blade.php          # News detail
    └── stories/
        ├── index.blade.php         # Stories listing
        └── show.blade.php          # Story detail

routes/
└── web.php                 # Routes configuration
```

## 🗄️ Database Schema

### Team Members
```
id, name, username, role, description, image_path, email, portfolio_url
```
**Sample**: Kimurin (Sound Designer), Coby Nova (Art Director), Xeonsm (Game Developer), Fynn_Kousei (Marketing Manager)

### Games
```
id, title, slug, description, cover_image, status, platform, release_date, features
```
**Status**: development, released, coming_soon
**Sample**: Project Alpha, Neon Dreams, Pixel Quest

### News
```
id, title, slug, content, featured_image, author_id, published, published_at
```
**Features**: Related to TeamMember (author), rich content

### Stories
```
id, title, slug, content, featured_image, author_id, category, published, published_at
```
**Categories**: Behind the Scenes, Milestone, Tutorial, dll

## 🚀 Getting Started

### Installation

1. Clone/download project
2. Install dependencies:
```bash
composer install
npm install
```

3. Setup environment:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure database di `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=website
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan migrations & seed data:
```bash
php artisan migrate:fresh --seed
```

7. Start development server:
```bash
php artisan serve
```

Website akan accessible di: `http://localhost:8000`

## 📝 Routes

| Route | Method | Controller | View |
|-------|--------|-----------|------|
| `/` | GET | HomeController@index | home |
| `/about` | GET | AboutController@index | about |
| `/games` | GET | GameController@index | games.index |
| `/games/{slug}` | GET | GameController@show | games.show |
| `/news` | GET | NewsController@index | news.index |
| `/news/{slug}` | GET | NewsController@show | news.show |
| `/stories` | GET | StoryController@index | stories.index |
| `/stories/{slug}` | StoryController@show | stories.show |

## 🎨 Styling

- **Primary Color**: `#d32f2f` (Red)
- **Dark Background**: `#1a1a1a` (Dark)
- **Card Background**: `#2a2a2a` (Dark Gray)
- **Text Light**: `#e0e0e0` (Light Gray)
- **Text Muted**: `#999` (Muted Gray)

CSS inline di layout dan inline di views. Bisa dipindahkan ke file terpisah.

## 💾 Sample Data

Database sudah di-seed dengan:
- 4 Team Members dengan deskripsi lengkap
- 3 Games dengan berbagai status
- 2 News items dengan author
- 2 Stories dengan category

## 🔧 Customization

### Menambah Team Member Baru

Database editor atau Laravel Tinker:
```bash
php artisan tinker
```

```php
\App\Models\TeamMember::create([
    'name' => 'John Doe',
    'username' => 'johndoe',
    'role' => 'Level Designer',
    'description' => 'Responsible for level design and world building...',
    'email' => 'john@zerobrain.studio',
    'portfolio_url' => 'https://...'
]);
```

### Menambah Game Baru

```php
\App\Models\Game::create([
    'title' => 'New Game Title',
    'slug' => 'new-game-title',
    'description' => '...',
    'status' => 'development',
    'platform' => 'PC, Web',
    'features' => json_encode(['Feature 1', 'Feature 2', ...])
]);
```

## 📦 Dependencies

- Laravel 11
- MySQL
- PHP 8.2+

## 🔐 Security

- CSRF protection enabled
- SQL injection prevention via Eloquent ORM
- XSS protection

## 📄 License

MIT License

## 👥 Author

Zero Brain Studio Team

---

**Note**: Website ini menggunakan database yang dinamis. Semua konten (games, news, team members, stories) dapat diupdate melalui database tanpa perlu edit file.
