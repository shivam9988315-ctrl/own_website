<x-frontend-layout>
    <h1 class="text-3xl font-bold mb-3">{{ $page->title ?? ($settings->company_name ?? 'Your Company Name') }}</h1>
    <div class="prose max-w-none mb-6">{!! $page->content ?? 'Welcome to our company website.' !!}</div>
    <h2 class="text-xl font-semibold mb-3">Services</h2>
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($services as $service)
            <article class="bg-white border rounded p-4">
                <h3 class="font-semibold">{{ $service->title }}</h3>
                <p class="text-sm text-gray-600">{{ $service->summary }}</p>
            </article>
        @endforeach
    </div>
</x-frontend-layout>
