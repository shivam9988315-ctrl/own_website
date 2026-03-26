<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="mb-8">
        <h1 class="text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $page->title ?? 'Blog' }}</h1>
        <p class="mt-4 max-w-2xl text-slate-600">Insights, best practices, and technical updates from our team.</p>
    </section>
    @php
        $defaultPosts = [
            [
                'title' => '5 Ways to Improve Website Performance in 2026',
                'date' => 'Mar 10, 2026',
                'excerpt' => 'Practical steps to optimize loading speed, improve Core Web Vitals, and increase conversion rates.',
            ],
            [
                'title' => 'How Custom Business Apps Reduce Operational Costs',
                'date' => 'Feb 24, 2026',
                'excerpt' => 'Discover how tailored digital workflows can automate repetitive tasks and improve team efficiency.',
            ],
            [
                'title' => 'Launching an eCommerce Store: A Complete Checklist',
                'date' => 'Feb 05, 2026',
                'excerpt' => 'A strategic checklist covering design, payment systems, product setup, and post-launch growth.',
            ],
        ];
    @endphp
    <div class="space-y-4">
        @forelse($posts as $post)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">
                <a href="{{ route('blog.show', $post->slug) }}" class="text-xl font-semibold text-slate-900">{{ $post->title }}</a>
                <p class="mt-2 text-sm text-slate-500">{{ optional($post->published_at)->format('M d, Y') }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($post->content ?? 'Read practical technology insights from the WebNova team.'), 140) }}</p>
            </article>
        @empty
            @foreach($defaultPosts as $post)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-300 hover:shadow-md">
                    <h2 class="text-xl font-semibold text-slate-900">{{ $post['title'] }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $post['date'] }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $post['excerpt'] }}</p>
                </article>
            @endforeach
        @endforelse
    </div>
    @if(method_exists($posts, 'links'))
        <div class="mt-6">{{ $posts->links() }}</div>
    @endif
</x-frontend-layout>
