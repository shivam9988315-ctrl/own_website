<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <h1 class="text-3xl font-bold mb-3">{{ $page->title ?? 'Portfolio' }}</h1>
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($items as $item)
            <article class="bg-white border rounded p-4">
                <h2 class="font-semibold">{{ $item->title }}</h2>
                <p class="text-sm text-gray-600">{{ $item->summary }}</p>
                @if($item->project_url)<a class="text-indigo-600 text-sm" href="{{ $item->project_url }}" target="_blank">Visit project</a>@endif
            </article>
        @endforeach
    </div>
</x-frontend-layout>
