<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <h1 class="text-3xl font-bold mb-3">{{ $page->title ?? 'Blog' }}</h1>
    <div class="space-y-4">
        @foreach($posts as $post)
            <article class="bg-white border rounded p-4">
                <a href="{{ route('blog.show', $post->slug) }}" class="text-xl font-semibold">{{ $post->title }}</a>
                <p class="text-sm text-gray-500">{{ optional($post->published_at)->format('M d, Y') }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</x-frontend-layout>
