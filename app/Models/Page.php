<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'key', 'locale', 'title', 'slug', 'content', 'is_published',
        'meta_title', 'meta_description', 'meta_keywords', 'og_title', 'og_description', 'og_image',
    ];
}
