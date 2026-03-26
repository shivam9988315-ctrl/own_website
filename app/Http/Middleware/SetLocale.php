<?php

namespace App\Http\Middleware;

use App\Models\Language;
use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $fallback = SiteSetting::query()->value('default_locale') ?? 'en';
        $activeCodes = Language::query()->where('is_active', true)->pluck('code')->all();
        $locale = session('locale', $fallback);

        if (! in_array($locale, $activeCodes, true)) {
            $locale = $fallback;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
