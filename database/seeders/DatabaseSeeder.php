<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );

        Language::query()->updateOrCreate(['code' => 'en'], ['name' => 'English', 'is_default' => true, 'is_active' => true]);
        Language::query()->updateOrCreate(['code' => 'ar'], ['name' => 'Arabic', 'is_default' => false, 'is_active' => true]);

        SiteSetting::query()->updateOrCreate(['id' => 1], [
            'company_name' => 'Your Company Name',
            'default_locale' => 'en',
            'admin_notification_email' => 'admin@example.com',
        ]);

        foreach (['home', 'about', 'services', 'portfolio', 'blog', 'contact'] as $key) {
            Page::query()->updateOrCreate(
                ['key' => $key, 'locale' => 'en'],
                ['title' => ucfirst($key), 'slug' => $key === 'home' ? '/' : $key, 'content' => ucfirst($key).' page content']
            );
        }
    }
}
