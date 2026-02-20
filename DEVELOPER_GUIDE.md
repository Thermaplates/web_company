# Developer Guide - Customization & Extension

Panduan untuk developer yang ingin customize atau extend Zero Brain Studio website.

## 🎨 Styling & Design Customization

### Color Scheme
Edit di [layouts/app.blade.php](resources/views/layouts/app.blade.php) dalam tag `<style>`:

```css
:root {
    --primary-color: #d32f2f;      /* Logo & accent color */
    --dark-bg: #1a1a1a;            /* Main background */
    --card-bg: #2a2a2a;            /* Card background */
    --text-light: #e0e0e0;         /* Main text */
    --text-muted: #999;            /* Secondary text */
}
```

### Common Customizations

**1. Ganti Primary Color:**
```css
--primary-color: #ff6b6b;  /* Lighter red */
```

**2. Ganti Font:**
```css
body {
    font-family: 'Your Custom Font', sans-serif;
}
```

**3. Update Navigation Links:**
Di `layouts/app.blade.php` section `<ul class="nav-links">`

**4. Update Footer:**
Di `layouts/app.blade.php` section `<footer>`

## 🏗️ Adding New Features

### 1. Add New Content Type (Contoh: Videos)

**Step 1: Create Migration**
```bash
php artisan make:migration create_videos_table
```

Edit `database/migrations/xxxx_create_videos_table.php`:
```php
Schema::create('videos', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description');
    $table->string('video_url');  // YouTube/Vimeo URL
    $table->foreignId('author_id')->nullable()->constrained('team_members');
    $table->boolean('published')->default(true);
    $table->timestamps();
});
```

**Step 2: Create Model**
```bash
php artisan make:model Video
```

`app/Models/Video.php`:
```php
class Video extends Model
{
    use HasFactory;
    
    protected $fillable = ['title', 'slug', 'description', 'video_url', 'author_id', 'published'];
    
    public function author()
    {
        return $this->belongsTo(TeamMember::class);
    }
}
```

**Step 3: Create Controller**
```bash
php artisan make:controller VideoController
```

**Step 4: Add Routes**
Di `routes/web.php`:
```php
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
```

### 2. Add Search Feature

**Create Search Route & Controller:**

```php
// routes/web.php
Route::get('/search', [SearchController::class, 'index'])->name('search');
```

```php
// app/Http/Controllers/SearchController.php
namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\News;
use App\Models\Story;

class SearchController extends Controller
{
    public function index()
    {
        $query = request('q');
        
        if (!$query || strlen($query) < 2) {
            return view('search', ['results' => []]);
        }
        
        $games = Game::where('title', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->get();
            
        $news = News::where('title', 'like', "%$query%")
            ->where('published', true)
            ->get();
            
        $stories = Story::where('title', 'like', "%$query%")
            ->where('published', true)
            ->get();
        
        return view('search', compact('games', 'news', 'stories', 'query'));
    }
}
```

**Create View:**
```bash
# resources/views/search.blade.php
```

### 3. Add Authentication (Admin Login)

```bash
composer require laravel/breeze --dev
php artisan breeze:install
php artisan migrate
```

Atau simple custom auth:
```bash
php artisan make:migration add_admin_to_team_members
```

## 🔌 API Integration

### Add JSON API Endpoint

```php
// app/Http/Controllers/Api/GameController.php
namespace App\Http\Controllers\Api;

use App\Models\Game;

class GameController
{
    public function index()
    {
        return response()->json(Game::all());
    }
}
```

Routes:
```php
// routes/api.php
Route::get('/games', [GameController::class, 'index']);
```

Test:
```
GET http://localhost:8000/api/games
```

## 📧 Email Notifications

### Notify author when comment added

```php
// Create Event
php artisan make:event CommentAdded

// Create Listener
php artisan make:listener NotifyAuthorOfComment --event=CommentAdded

// Create Mail
php artisan make:mail CommentNotification
```

## 🔐 Security Best Practices

1. **XSS Prevention**: Blade auto-escapes by default
   ```blade
   {{ $user->name }}         {{-- Safe --}}
   {!! $content !!}          {{-- Only when trusted --}}
   ```

2. **CSRF Protection**: Built-in, just add to forms
   ```blade
   @csrf
   ```

3. **SQL Injection**: Use Eloquent (already used)
   ```php
   Game::where('title', $input)->first();  {{-- Safe --}}
   ```

4. **Validation**: Add form validation
   ```php
   $validated = request()->validate([
       'title' => 'required|string|max:255',
       'description' => 'required|string|min:10'
   ]);
   ```

## 📱 Making it Mobile Responsive

Current CSS sudah responsive. Untuk customize:

```css
@media (max-width: 768px) {
    .nav-links {
        flex-direction: column;
        gap: 1rem;
    }
    
    .cards-grid {
        grid-template-columns: 1fr;
    }
}
```

## 🔄 Working with Git/Version Control

```bash
# Initialize git
git init
git add .
git commit -m "Initial commit - Zero Brain Studio"

# Ignore sensitive files
# .env, storage/*, bootstrap/cache/*
echo ".env" >> .gitignore
```

## 📦 Deployment

### Steps to deploy:

1. Clone repository
2. Install dependencies:
   ```bash
   composer install --no-dev
   npm install && npm run build
   ```

3. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database & run migrations:
   ```bash
   php artisan migrate --force
   ```

5. Compile assets:
   ```bash
   npm run build
   ```

6. Set up file permissions:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

## 🧪 Testing

Create tests:
```bash
php artisan make:test GameTest
```

Run tests:
```bash
php artisan test
```

## 📚 Useful Commands

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:fresh        # Refresh database
php artisan tinker              # Interactive shell
php artisan db:seed             # Seed specific seeder
php artisan db:wipe             # Wipe database

# Cache
php artisan cache:clear         # Clear cache
php artisan config:clear        # Clear config cache
php artisan view:clear          # Clear view cache

# Development
php artisan serve               # Start server
php artisan queue:work          # Process jobs (if using)
php artisan schedule:work       # Process scheduled tasks

# Code
php artisan make:model Name     # Create model
php artisan make:controller Name # Create controller
php artisan make:migration Name # Create migration
php artisan make:seeder Name    # Create seeder
```

## 🐛 Debugging

### Enable Debug Mode

In `.env`:
```
APP_DEBUG=true
```

### Use dd() helper:
```php
dd($variable);  // Dump & die
dd(DB::getQueryLog());  // See SQL queries
```

### Log messages:
```php
Log::debug('Debug message', ['context' => $data]);
```

Check logs in: `storage/logs/`

## 🚀 Performance Tips

1. **Optimize Database Queries:**
   ```php
   Game::with('author')->get();  // Eager load relations
   ```

2. **Cache Results:**
   ```php
   Cache::remember('games', 3600, function() {
       return Game::all();
   });
   ```

3. **Use Pagination:**
   ```php
   Game::paginate(12);  // Better than loading all
   ```

4. **Minify Assets:**
   ```bash
   npm run build
   ```

---

**Questions?** Check Laravel docs: https://laravel.com/docs
