<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="grid gap-8 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-indigo-300">About Company</p>
            <h1 class="text-4xl font-semibold text-white lg:text-5xl">{{ $page->title ?? 'About Us' }}</h1>
            <div class="mt-5 text-base leading-relaxed text-slate-300">{!! $page->content ?? 'Company overview content.' !!}</div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900 p-8">
            <h2 class="text-xl font-semibold text-white">Why businesses choose us</h2>
            <ul class="mt-5 space-y-3 text-sm text-slate-300">
                <li class="rounded-xl border border-white/10 bg-slate-800/70 p-4">Enterprise-grade quality and maintainable code.</li>
                <li class="rounded-xl border border-white/10 bg-slate-800/70 p-4">Transparent process with reliable delivery timelines.</li>
                <li class="rounded-xl border border-white/10 bg-slate-800/70 p-4">Business-focused solutions for measurable outcomes.</li>
            </ul>
        </div>
    </section>
</x-frontend-layout>
