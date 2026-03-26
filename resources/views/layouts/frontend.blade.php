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
<body class="bg-slate-950 text-slate-100 antialiased">
    <div class="fixed inset-x-0 top-0 -z-10 h-[30rem] bg-gradient-to-b from-indigo-700/20 to-transparent"></div>
    <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/80 backdrop-blur-xl">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">{{ $settings->company_name ?? 'WebNova Technologies' }}</a>
            <nav class="hidden items-center gap-7 text-sm text-slate-300 md:flex">
                <a class="transition hover:text-white" href="{{ route('about') }}">About</a>
                <a class="transition hover:text-white" href="{{ route('services') }}">Services</a>
                <a class="transition hover:text-white" href="{{ route('portfolio') }}">Portfolio</a>
                <a class="transition hover:text-white" href="{{ route('blog') }}">Blog</a>
                <a class="rounded-full border border-indigo-400/50 bg-indigo-500/20 px-4 py-1.5 text-white transition hover:bg-indigo-500/40" href="{{ route('contact') }}">Contact</a>
            </nav>
            <form action="{{ route('language.switch') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <select name="locale" class="rounded-full border border-white/20 bg-slate-900 px-3 py-1 text-xs text-slate-100" onchange="this.form.submit()">
                    @foreach($languages ?? [] as $lang)
                        <option value="{{ $lang->code }}" @selected(app()->getLocale() === $lang->code)>{{ strtoupper($lang->code) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="border-t border-white/10 md:hidden">
            <div class="mx-auto flex w-full max-w-7xl gap-4 overflow-x-auto px-4 py-3 text-xs text-slate-300 sm:px-6">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('portfolio') }}">Portfolio</a>
                <a href="{{ route('blog') }}">Blog</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </header>
    <main class="mx-auto w-full max-w-7xl px-4 pb-20 pt-10 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-300/20 bg-emerald-500/10 p-4 text-emerald-200">{{ session('success') }}</div>
        @endif
        {{ $slot }}
    </main>
    <footer class="border-t border-white/10 bg-slate-950/80">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-slate-400 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <p>&copy; {{ date('Y') }} {{ $settings->company_name ?? 'WebNova Technologies' }}. All rights reserved.</p>
            <p>Built for trust, performance, and growth.</p>
        </div>
    </footer>
</body>
</html>
