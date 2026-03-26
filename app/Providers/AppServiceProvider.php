<?php

namespace App\Providers;

use App\Models\Language;
use App\Models\SiteSetting;
use App\Models\Translation;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $locale = app()->getLocale();
            $settings = SiteSetting::query()->first();
            $languages = Language::query()->where('is_active', true)->orderByDesc('is_default')->get();
            $translations = Translation::query()
                ->where('locale', $locale)
                ->pluck('translation_value', 'translation_key')
                ->all();

            $view->with(compact('settings', 'languages', 'translations'));
        });
    }
}
