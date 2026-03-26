<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="grid gap-8 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">About Company</p>
            <h1 class="text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $page->title ?? 'About WebNova Technologies' }}</h1>
            <div class="mt-5 text-base leading-relaxed text-slate-600">{!! $page->content ?? '<p>WebNova Technologies is a Lahore-based digital solutions company helping businesses build modern products with confidence. We combine strategy, design, and engineering to deliver web experiences that are fast, scalable, and customer-focused.</p><p class="mt-4">Our team works as a long-term technology partner for startups, SMEs, and established companies that want reliable delivery and measurable outcomes.</p>' !!}</div>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Mission &amp; Vision</h2>
            <ul class="mt-5 space-y-3 text-sm text-slate-600">
                <li class="rounded-xl border border-slate-200 bg-slate-50 p-4"><strong class="text-slate-900">Mission:</strong> To help businesses transform digitally through practical, high-quality, and growth-oriented technology solutions.</li>
                <li class="rounded-xl border border-slate-200 bg-slate-50 p-4"><strong class="text-slate-900">Vision:</strong> To become a trusted regional technology partner known for innovation, transparency, and long-term client success.</li>
                <li class="rounded-xl border border-slate-200 bg-slate-50 p-4"><strong class="text-slate-900">Core Values:</strong> Ownership, clarity, collaboration, and continuous improvement in every project we deliver.</li>
            </ul>
        </div>
    </section>

    <section class="mt-14">
        <h2 class="text-2xl font-semibold text-slate-900 lg:text-3xl">Meet Our Leadership Team</h2>
        <p class="mt-3 max-w-2xl text-sm text-slate-600">A multidisciplinary team of strategists, engineers, and product thinkers focused on long-term client success.</p>
        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80" alt="CEO portrait" class="h-56 w-full rounded-xl object-cover">
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Ahmed Raza</h3>
                <p class="text-sm text-indigo-600">Chief Executive Officer</p>
                <p class="mt-2 text-sm text-slate-600">Leads company strategy, partnerships, and delivery excellence across all client engagements.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80" alt="CTO portrait" class="h-56 w-full rounded-xl object-cover">
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Sana Malik</h3>
                <p class="text-sm text-indigo-600">Chief Technology Officer</p>
                <p class="mt-2 text-sm text-slate-600">Oversees architecture, engineering standards, and scalable technology decisions.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80" alt="Product lead portrait" class="h-56 w-full rounded-xl object-cover">
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Hamza Iqbal</h3>
                <p class="text-sm text-indigo-600">Head of Product</p>
                <p class="mt-2 text-sm text-slate-600">Ensures every solution is user-centered, measurable, and aligned with business outcomes.</p>
            </article>
        </div>
    </section>
</x-frontend-layout>
