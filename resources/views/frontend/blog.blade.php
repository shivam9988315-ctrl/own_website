<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-white lg:text-5xl">{{ $page->title ?? 'Blog' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-300">Insights, best practices, and technical updates from our team.</p>
    </section>
    <div class="space-y-4">
        @foreach($posts as $post)
            <article class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:border-indigo-400/40">
                <a href="{{ route('blog.show', $post->slug) }}" class="text-xl font-semibold text-white">{{ $post->title }}</a>
                <p class="mt-2 text-sm text-slate-400">{{ optional($post->published_at)->format('M d, Y') }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
</x-frontend-layout>
