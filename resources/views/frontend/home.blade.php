<x-frontend-layout>
    <section class="relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 p-8 shadow-2xl shadow-indigo-900/20 lg:p-14">
        <p class="mb-4 inline-flex rounded-full border border-indigo-400/30 bg-indigo-500/10 px-4 py-1 text-xs font-medium uppercase tracking-[0.2em] text-indigo-200">Trusted IT Partner</p>
        <h1 class="max-w-3xl text-4xl font-semibold leading-tight text-white lg:text-6xl">{{ $page->title ?? ($settings->company_name ?? 'Your Company Name') }}</h1>
        <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300">{!! strip_tags($page->content ?? 'We help ambitious businesses scale through premium digital products, robust engineering, and strategic technology execution.') !!}</p>
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('contact') }}" class="rounded-full bg-indigo-500 px-6 py-3 text-sm font-medium text-white transition hover:bg-indigo-400">Start Your Project</a>
            <a href="{{ route('services') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-medium text-white transition hover:border-white/50">Explore Services</a>
        </div>
    </section>

    <section class="mt-14">
        <div class="mb-6 flex items-end justify-between">
            <h2 class="text-2xl font-semibold text-white lg:text-3xl">Our Services</h2>
            <a href="{{ route('services') }}" class="text-sm text-indigo-300 transition hover:text-indigo-200">View all</a>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
                <article class="group rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-indigo-400/40 hover:shadow-xl hover:shadow-indigo-900/20">
                    <div class="mb-4 h-10 w-10 rounded-lg bg-indigo-500/15 text-indigo-300 ring-1 ring-indigo-400/30"></div>
                    <h3 class="text-lg font-semibold text-white">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $service->summary }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-14 rounded-3xl border border-white/10 bg-slate-900/70 p-8 lg:p-10">
        <h2 class="text-2xl font-semibold text-white">What clients say</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            <blockquote class="rounded-2xl border border-white/10 bg-slate-800/60 p-5 text-sm text-slate-300">"Great quality, clear communication, and excellent delivery speed."</blockquote>
            <blockquote class="rounded-2xl border border-white/10 bg-slate-800/60 p-5 text-sm text-slate-300">"They transformed our ideas into a reliable and scalable product."</blockquote>
            <blockquote class="rounded-2xl border border-white/10 bg-slate-800/60 p-5 text-sm text-slate-300">"Professional execution with strong business understanding."</blockquote>
        </div>
    </section>
</x-frontend-layout>
