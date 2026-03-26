<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle ?? ($settings->seo_meta_title ?? $settings->company_name ?? 'Company Website') }}</title>
    <meta name="description" content="{{ $metaDescription ?? ($settings->seo_meta_description ?? '') }}">
    <meta name="keywords" content="{{ $metaKeywords ?? ($settings->seo_keywords ?? '') }}">
    <meta property="og:title" content="{{ $ogTitle ?? ($settings->og_title ?? $settings->company_name ?? '') }}">
    <meta property="og:description" content="{{ $ogDescription ?? ($settings->og_description ?? '') }}">
    <meta property="og:image" content="{{ isset($settings->og_image) ? asset('storage/'.$settings->og_image) : '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="bg-white border-b">
        <div class="max-w-6xl mx-auto p-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold">{{ $settings->company_name ?? 'Your Company Name' }}</a>
            <nav class="flex gap-3 text-sm">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('portfolio') }}">Portfolio</a>
                <a href="{{ route('blog') }}">Blog</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
            <form action="{{ route('language.switch') }}" method="POST">
                @csrf
                <select name="locale" class="text-sm rounded border-gray-300" onchange="this.form.submit()">
                    @foreach($languages ?? [] as $lang)
                        <option value="{{ $lang->code }}" @selected(app()->getLocale() === $lang->code)>{{ strtoupper($lang->code) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </header>
    <main class="max-w-6xl mx-auto p-4">
        @if(session('success'))<div class="p-3 mb-4 text-green-800 bg-green-100 rounded">{{ session('success') }}</div>@endif
        {{ $slot }}
    </main>
</body>
</html>
