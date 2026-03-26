<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $page->title ?? 'Portfolio' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-600">A showcase of selected projects delivered with precision, clarity, and measurable business impact.</p>
    </section>
    @php
        $defaultProjects = [
            [
                'title' => 'RetailMax eCommerce Platform',
                'summary' => 'A complete online retail solution with product catalog, checkout, and order tracking.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'MediConnect Appointment System',
                'summary' => 'A patient-friendly booking portal with doctor availability and automated reminders.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'BuildTrack Operations Dashboard',
                'summary' => 'A custom project monitoring dashboard for construction teams and stakeholders.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'LearnSphere LMS Portal',
                'summary' => 'A modern learning management platform with progress tracking and assessments.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'FinTrack Analytics Suite',
                'summary' => 'A financial insights platform that transforms raw data into executive dashboards.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1551281044-8b5bdc7f5d7a?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'FleetOps Logistics Portal',
                'summary' => 'A route planning and delivery tracking system for logistics and transport companies.',
                'project_url' => '#',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80',
            ],
        ];
    @endphp
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($items as $item)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">
                <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $item->title }}" class="mb-4 h-44 w-full rounded-xl object-cover">
                <h2 class="text-lg font-semibold text-slate-900">{{ $item->title }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item->summary }}</p>
                <p class="mt-3 text-xs font-medium uppercase tracking-wide text-emerald-600">Result: +32% conversion uplift</p>
                @if($item->project_url)<a class="mt-4 inline-block text-sm text-indigo-600 transition hover:text-indigo-500" href="{{ $item->project_url }}" target="_blank">Visit project</a>@endif
            </article>
        @empty
            @foreach($defaultProjects as $project)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="mb-4 h-44 w-full rounded-xl object-cover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $project['title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $project['summary'] }}</p>
                    <p class="mt-3 text-xs font-medium uppercase tracking-wide text-emerald-600">Result: +32% conversion uplift</p>
                    <a class="mt-4 inline-block text-sm text-indigo-600 transition hover:text-indigo-500" href="{{ $project['project_url'] }}" target="_blank">Visit project</a>
                </article>
            @endforeach
        @endforelse
    </div>
</x-frontend-layout>
