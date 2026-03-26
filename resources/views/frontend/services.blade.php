<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <h1 class="text-3xl font-bold mb-3">{{ $page->title ?? 'Services' }}</h1>
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($services as $service)
            <article class="bg-white border rounded p-4">
                <h2 class="font-semibold">{{ $service->title }}</h2>
                <p class="text-sm text-gray-600 mb-2">{{ $service->summary }}</p>
                <div class="text-sm">{!! $service->description !!}</div>
            </article>
        @endforeach
    </div>
</x-frontend-layout>
