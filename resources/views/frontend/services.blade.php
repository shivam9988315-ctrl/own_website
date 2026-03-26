<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-white lg:text-5xl">{{ $page->title ?? 'Services' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-300">Premium digital services tailored for modern companies that need speed, security, and scalability.</p>
    </section>
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach($services as $service)
            <article class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-indigo-400/30">
                <h2 class="text-lg font-semibold text-white">{{ $service->title }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $service->summary }}</p>
                <div class="mt-4 border-t border-white/10 pt-4 text-sm text-slate-400">{!! $service->description !!}</div>
            </article>
        @endforeach
    </div>
</x-frontend-layout>
