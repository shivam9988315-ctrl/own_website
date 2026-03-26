<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'locale', 'title', 'slug', 'summary', 'description', 'image', 'sort_order', 'is_published',
        'meta_title', 'meta_description', 'meta_keywords', 'og_title', 'og_description', 'og_image',
    ];
}
