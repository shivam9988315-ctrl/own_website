<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle ?? ($settings->seo_meta_title ?? 'WebNova Technologies | Modern IT Solutions') }}</title>
    <meta name="description" content="{{ $metaDescription ?? ($settings->seo_meta_description ?? 'WebNova Technologies provides web development, eCommerce, custom software, and IT consulting services for modern businesses.') }}">
    <meta name="keywords" content="{{ $metaKeywords ?? ($settings->seo_keywords ?? 'IT company, web development, custom software, ecommerce solutions, IT consulting, Lahore') }}">
    <meta property="og:title" content="{{ $ogTitle ?? ($settings->og_title ?? 'WebNova Technologies') }}">
    <meta property="og:description" content="{{ $ogDescription ?? ($settings->og_description ?? 'Modern digital solutions for growth-focused businesses.') }}">
    <meta property="og:image" content="{{ isset($settings->og_image) ? asset('storage/'.$settings->og_image) : '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="fixed inset-x-0 top-0 -z-10 h-[28rem] bg-gradient-to-b from-indigo-100 to-transparent"></div>
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-lg font-semibold tracking-tight text-slate-900">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-sm font-bold text-white shadow-lg shadow-indigo-500/20">WN</span>
                <span>{{ $settings->company_name ?? 'WebNova Technologies' }}</span>
            </a>
            <nav class="hidden items-center gap-7 text-sm md:flex">
                <a class="transition {{ request()->routeIs('about') ? 'font-semibold text-indigo-700' : 'text-slate-600 hover:text-slate-900' }}" href="{{ route('about') }}">About</a>
                <a class="transition {{ request()->routeIs('services') ? 'font-semibold text-indigo-700' : 'text-slate-600 hover:text-slate-900' }}" href="{{ route('services') }}">Services</a>
                <a class="transition {{ request()->routeIs('portfolio') ? 'font-semibold text-indigo-700' : 'text-slate-600 hover:text-slate-900' }}" href="{{ route('portfolio') }}">Portfolio</a>
                <a class="transition {{ request()->routeIs('blog') || request()->routeIs('blog.show') ? 'font-semibold text-indigo-700' : 'text-slate-600 hover:text-slate-900' }}" href="{{ route('blog') }}">Blog</a>
                <a class="rounded-full px-4 py-1.5 transition {{ request()->routeIs('contact') ? 'border border-indigo-400 bg-indigo-100 font-semibold text-indigo-700' : 'border border-indigo-300 bg-indigo-50 text-indigo-700 hover:bg-indigo-100' }}" href="{{ route('contact') }}">Contact</a>
            </nav>
            <div class="flex items-center gap-2">
                <a href="{{ route('contact') }}" class="hidden rounded-full bg-indigo-600 px-4 py-2 text-xs font-medium text-white transition hover:bg-indigo-500 lg:inline-flex">Get a Free Consultation</a>
                <form action="{{ route('language.switch') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <select name="locale" class="rounded-full border border-slate-300 bg-white px-3 py-1 text-xs text-slate-700" onchange="this.form.submit()">
                    @foreach($languages ?? [] as $lang)
                        <option value="{{ $lang->code }}" @selected(app()->getLocale() === $lang->code)>{{ strtoupper($lang->code) }}</option>
                    @endforeach
                </select>
                </form>
            </div>
        </div>
        <div class="border-t border-slate-200 md:hidden">
            <div class="mx-auto flex w-full max-w-7xl gap-4 overflow-x-auto px-4 py-3 text-xs sm:px-6">
                <a class="{{ request()->routeIs('about') ? 'font-semibold text-indigo-700' : 'text-slate-600' }}" href="{{ route('about') }}">About</a>
                <a class="{{ request()->routeIs('services') ? 'font-semibold text-indigo-700' : 'text-slate-600' }}" href="{{ route('services') }}">Services</a>
                <a class="{{ request()->routeIs('portfolio') ? 'font-semibold text-indigo-700' : 'text-slate-600' }}" href="{{ route('portfolio') }}">Portfolio</a>
                <a class="{{ request()->routeIs('blog') || request()->routeIs('blog.show') ? 'font-semibold text-indigo-700' : 'text-slate-600' }}" href="{{ route('blog') }}">Blog</a>
                <a class="{{ request()->routeIs('contact') ? 'font-semibold text-indigo-700' : 'text-slate-600' }}" href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </header>
    <main class="mx-auto w-full max-w-7xl px-4 pb-20 pt-10 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">{{ session('success') }}</div>
        @endif
        {{ $slot }}
    </main>
    <footer class="border-t border-slate-200 bg-white/80">
        <div class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 text-sm text-slate-400 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div>
                <h3 class="text-base font-semibold text-slate-900">{{ $settings->company_name ?? 'WebNova Technologies' }}</h3>
                <p class="mt-3 leading-relaxed text-slate-600">We deliver reliable digital solutions that help businesses launch faster, operate smarter, and scale confidently.</p>
            </div>
            <div>
                <h3 class="text-base font-semibold text-slate-900">Quick Links</h3>
                <div class="mt-3 grid grid-cols-2 gap-y-2">
                    <a class="transition hover:text-slate-900" href="{{ route('home') }}">Home</a>
                    <a class="transition hover:text-slate-900" href="{{ route('about') }}">About</a>
                    <a class="transition hover:text-slate-900" href="{{ route('services') }}">Services</a>
                    <a class="transition hover:text-slate-900" href="{{ route('portfolio') }}">Portfolio</a>
                    <a class="transition hover:text-slate-900" href="{{ route('blog') }}">Blog</a>
                    <a class="transition hover:text-slate-900" href="{{ route('contact') }}">Contact</a>
                </div>
            </div>
            <div>
                <h3 class="text-base font-semibold text-slate-900">Contact & Social</h3>
                <p class="mt-3 text-slate-600">contact@webnova.com</p>
                <p class="mt-1 text-slate-600">+92 300 1234567</p>
                <p class="mt-1 text-slate-600">Business District, Lahore, Pakistan</p>
                <div class="mt-4 flex items-center gap-3 text-slate-600">
                    <a href="#" class="rounded-full border border-slate-300 px-3 py-1 transition hover:border-indigo-300 hover:text-slate-900">LinkedIn</a>
                    <a href="#" class="rounded-full border border-slate-300 px-3 py-1 transition hover:border-indigo-300 hover:text-slate-900">Facebook</a>
                    <a href="#" class="rounded-full border border-slate-300 px-3 py-1 transition hover:border-indigo-300 hover:text-slate-900">X</a>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-200 py-4 text-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ $settings->company_name ?? 'WebNova Technologies' }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
