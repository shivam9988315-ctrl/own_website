<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <h1 class="text-3xl font-bold mb-3">{{ $page->title ?? 'About Us' }}</h1>
    <div class="prose max-w-none">{!! $page->content ?? 'Company overview content.' !!}</div>
</x-frontend-layout>
