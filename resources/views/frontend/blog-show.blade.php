<x-frontend-layout :meta-title="$post->meta_title ?? $post->title" :meta-description="$post->meta_description ?? null">
    <a href="{{ route('blog') }}" class="text-sm text-indigo-600">Back to blog</a>
    <h1 class="text-3xl font-bold my-3">{{ $post->title }}</h1>
    <div class="prose max-w-none">{!! $post->content !!}</div>
</x-frontend-layout>
