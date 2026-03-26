<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $page->title ?? 'Services' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-600">Premium digital services tailored for modern companies that need speed, security, and scalability.</p>
    </section>
    @php
        $defaultServices = [
            [
                'title' => 'Web Development',
                'icon' => 'WD',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80',
                'summary' => 'Custom corporate websites and landing pages designed to convert and perform.',
                'description' => 'From UX planning to deployment, we build responsive websites with clean architecture, strong SEO foundations, and optimized page speed.',
            ],
            [
                'title' => 'eCommerce Solutions',
                'icon' => 'EC',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1000&q=80',
                'summary' => 'Scalable online stores built for growth, customer trust, and smooth checkout.',
                'description' => 'We develop complete eCommerce platforms with secure payment integrations, product management workflows, and conversion optimization.',
            ],
            [
                'title' => 'Custom Applications',
                'icon' => 'CA',
                'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=1000&q=80',
                'summary' => 'Business-focused apps and internal tools tailored to your operations.',
                'description' => 'Whether you need a client portal, CRM extension, or process automation dashboard, we create maintainable apps that improve team productivity.',
            ],
            [
                'title' => 'IT Consulting',
                'icon' => 'IT',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80',
                'summary' => 'Strategic technology consulting for better decisions and stronger digital roadmaps.',
                'description' => 'We evaluate your current systems, identify opportunities, and define practical strategies to improve efficiency, security, and scalability.',
            ],
        ];
    @endphp
    <div class="grid gap-5 md:grid-cols-2">
        @forelse($services as $service)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 text-xs font-semibold text-indigo-700">
                    {{ strtoupper(substr($service->title, 0, 2)) }}
                </div>
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=80" alt="{{ $service->title }}" class="mb-4 h-40 w-full rounded-xl object-cover">
                <h2 class="text-lg font-semibold text-slate-900">{{ $service->title }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->summary }}</p>
                <div class="mt-4 border-t border-slate-200 pt-4 text-sm text-slate-500">{!! $service->description !!}</div>
            </article>
        @empty
            @foreach($defaultServices as $service)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                    <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 text-xs font-semibold text-indigo-700">{{ $service['icon'] }}</div>
                    <img src="{{ $service['image'] }}" alt="{{ $service['title'] }}" class="mb-4 h-40 w-full rounded-xl object-cover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $service['title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service['summary'] }}</p>
                    <div class="mt-4 border-t border-slate-200 pt-4 text-sm text-slate-500">{{ $service['description'] }}</div>
                </article>
            @endforeach
        @endforelse
    </div>
</x-frontend-layout>
