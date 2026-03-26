<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = [
        'locale', 'title', 'slug', 'summary', 'description', 'client_name', 'project_url',
        'image', 'sort_order', 'is_published', 'meta_title', 'meta_description', 'meta_keywords',
    ];
}
