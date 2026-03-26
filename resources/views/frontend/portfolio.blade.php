<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-white lg:text-5xl">{{ $page->title ?? 'Portfolio' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-300">A showcase of selected projects delivered with precision, clarity, and measurable business impact.</p>
    </section>
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach($items as $item)
            <article class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:border-indigo-400/30">
                <h2 class="text-lg font-semibold text-white">{{ $item->title }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $item->summary }}</p>
                @if($item->project_url)<a class="mt-4 inline-block text-sm text-indigo-300 transition hover:text-indigo-200" href="{{ $item->project_url }}" target="_blank">Visit project</a>@endif
            </article>
        @endforeach
    </div>
</x-frontend-layout>
