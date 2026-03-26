<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'locale', 'title', 'slug', 'author_name', 'content', 'featured_image', 'is_published', 'published_at',
        'meta_title', 'meta_description', 'meta_keywords', 'og_title', 'og_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
