<x-frontend-layout :meta-title="$post->meta_title ?? $post->title" :meta-description="$post->meta_description ?? null">
    <a href="{{ route('blog') }}" class="text-sm text-indigo-300 transition hover:text-indigo-200">Back to blog</a>
    <h1 class="my-4 text-4xl font-semibold text-white lg:text-5xl">{{ $post->title }}</h1>
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-8">
        <div class="prose prose-invert max-w-none">{!! $post->content !!}</div>
    </article>
</x-frontend-layout>
