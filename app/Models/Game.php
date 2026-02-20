<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'status',
        'release_date',
        'features',
        'platform',
    ];

    protected $casts = [
        'release_date' => 'date',
        'features' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
