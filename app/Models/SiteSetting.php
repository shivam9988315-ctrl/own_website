<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'company_name', 'company_email', 'company_phone', 'company_address', 'logo_path',
        'default_locale', 'supported_locales', 'seo_meta_title', 'seo_meta_description', 'seo_keywords',
        'og_title', 'og_description', 'og_image', 'admin_notification_email',
    ];

    protected function casts(): array
    {
        return [
            'supported_locales' => 'array',
        ];
    }
}
