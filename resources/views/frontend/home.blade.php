<x-frontend-layout>
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70 lg:p-14">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 left-20 h-56 w-56 rounded-full bg-cyan-200/40 blur-3xl"></div>
        <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="mb-4 inline-flex rounded-full border border-indigo-200 bg-indigo-50 px-4 py-1 text-xs font-medium uppercase tracking-[0.2em] text-indigo-700">Trusted IT Partner</p>
                <h1 class="max-w-4xl text-4xl font-bold leading-tight text-slate-900 lg:text-6xl">{{ $page->title ?? 'We Build Revenue-Driven Digital Products for Growing Businesses' }}</h1>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600">{!! strip_tags($page->content ?? 'WebNova Technologies designs and develops high-performing websites, eCommerce stores, and custom business platforms that help companies scale faster and operate smarter.') !!}</p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('contact') }}" class="rounded-full bg-indigo-600 px-6 py-3 text-sm font-medium text-white transition hover:-translate-y-0.5 hover:bg-indigo-500">Get a Free Consultation</a>
                    <a href="{{ route('services') }}" class="rounded-full border border-slate-300 px-6 py-3 text-sm font-medium text-slate-700 transition hover:-translate-y-0.5 hover:border-slate-400">Explore Services</a>
                    <a href="{{ route('portfolio') }}" class="rounded-full border border-indigo-200 bg-indigo-50 px-6 py-3 text-sm font-medium text-indigo-700 transition hover:-translate-y-0.5 hover:bg-indigo-100">See Our Work</a>
                </div>
                <div class="mt-6 flex flex-wrap gap-4 text-xs text-slate-500">
                    <span class="rounded-full bg-slate-100 px-3 py-1">Trusted by startups and SMEs</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1">Delivery-focused engineering team</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1">Free strategy consultation</span>
                </div>
            </div>
            <div class="group relative">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80" alt="WebNova team collaborating on a technology project" class="h-80 w-full rounded-2xl object-cover shadow-lg transition duration-500 group-hover:scale-[1.02] lg:h-[26rem]">
                <div class="absolute bottom-4 left-4 rounded-xl bg-white/90 px-4 py-3 shadow-md backdrop-blur">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Client success focus</p>
                    <p class="mt-1 text-sm font-medium text-slate-700">From idea validation to launch and scale</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-10 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-indigo-50 p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-3xl font-semibold text-slate-900">120+</p>
            <p class="mt-2 text-sm text-slate-600">Successful digital projects delivered</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-cyan-50 p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-3xl font-semibold text-slate-900">8+ Years</p>
            <p class="mt-2 text-sm text-slate-600">Experience in modern web technologies</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-violet-50 p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-3xl font-semibold text-slate-900">98%</p>
            <p class="mt-2 text-sm text-slate-600">Client satisfaction and repeat business rate</p>
        </div>
    </section>

    <section class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Clients & Partners</p>
        <div class="mt-4 grid grid-cols-2 gap-3 text-center text-sm font-medium text-slate-500 sm:grid-cols-3 lg:grid-cols-6">
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Nexa Retail</span>
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Prime Medics</span>
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Atlas Build</span>
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">LogiChain</span>
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">EduSphere</span>
            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Finova Group</span>
        </div>
    </section>

    <section class="mt-14 rounded-3xl border border-slate-200 bg-white p-8 lg:p-10">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr] lg:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">About WebNova</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">A technology partner built for long-term growth</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600">We are a multidisciplinary team of strategists, designers, and engineers helping ambitious companies launch digital products with speed and confidence. Our process combines business clarity, modern architecture, and measurable outcomes.</p>
                <a href="{{ route('about') }}" class="mt-5 inline-flex text-sm font-medium text-indigo-600 transition hover:text-indigo-500">Learn more about us</a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-3 text-center">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80" alt="Ahmed Raza profile" class="mx-auto h-20 w-20 rounded-full object-cover">
                    <p class="mt-3 text-sm font-semibold text-slate-900">Ahmed Raza</p>
                    <p class="text-xs text-slate-500">CEO</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-3 text-center">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80" alt="Sana Malik profile" class="mx-auto h-20 w-20 rounded-full object-cover">
                    <p class="mt-3 text-sm font-semibold text-slate-900">Sana Malik</p>
                    <p class="text-xs text-slate-500">CTO</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mt-14">
        <div class="mb-6 flex items-end justify-between">
            <h2 class="text-2xl font-semibold text-slate-900 lg:text-3xl">Our Services</h2>
            <a href="{{ route('services') }}" class="text-sm text-indigo-600 transition hover:text-indigo-500">View all</a>
        </div>
        @php
            $defaultServices = [
                [
                    'title' => 'Web Development',
                    'summary' => 'Fast, responsive, and SEO-friendly websites tailored to your brand and business goals.',
                ],
                [
                    'title' => 'eCommerce Solutions',
                    'summary' => 'Conversion-focused online stores with secure payments, inventory workflows, and analytics.',
                ],
                [
                    'title' => 'Custom Applications',
                    'summary' => 'Purpose-built web apps and dashboards designed around your operations and team processes.',
                ],
            ];
        @endphp
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $service)
                <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                    <div class="mb-4 h-10 w-10 rounded-lg bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200"></div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->summary }}</p>
                </article>
            @empty
                @foreach($defaultServices as $service)
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-sm font-bold text-indigo-700 ring-1 ring-indigo-200">IT</div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ $service['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service['summary'] }}</p>
                        <a href="{{ route('services') }}" class="mt-4 inline-block text-sm font-medium text-indigo-600 transition group-hover:text-indigo-500">Learn more</a>
                    </article>
                @endforeach
            @endforelse
        </div>
    </section>

    <section class="mt-14">
        <div class="mb-6 flex items-end justify-between">
            <h2 class="text-2xl font-semibold text-slate-900 lg:text-3xl">Featured Projects</h2>
            <a href="{{ route('portfolio') }}" class="text-sm text-indigo-600 transition hover:text-indigo-500">See portfolio</a>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1556742031-c6961e8560b0?auto=format&fit=crop&w=1000&q=80" alt="Retail eCommerce platform" class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="p-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-emerald-600">+40% online sales</p>
                    <h3 class="text-lg font-semibold text-slate-900">RetailMax Online Store</h3>
                    <p class="mt-2 text-sm text-slate-600">A conversion-focused eCommerce experience with custom checkout and integrated analytics.</p>
                </div>
            </article>
            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=1000&q=80" alt="Business analytics dashboard" class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="p-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-emerald-600">-28% operational delays</p>
                    <h3 class="text-lg font-semibold text-slate-900">BuildTrack Dashboard</h3>
                    <p class="mt-2 text-sm text-slate-600">A real-time operations dashboard used by distributed teams to monitor KPIs and project status.</p>
                </div>
            </article>
            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">
                <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1000&q=80" alt="Learning management platform" class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="p-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-emerald-600">3x faster onboarding</p>
                    <h3 class="text-lg font-semibold text-slate-900">LearnSphere Platform</h3>
                    <p class="mt-2 text-sm text-slate-600">A scalable learning portal featuring role-based access and automated progress reporting.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="mt-14 rounded-3xl border border-slate-200 bg-white p-8 lg:p-10">
        <h2 class="text-2xl font-bold text-slate-900">What clients say</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            <blockquote class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
                "Great quality, clear communication, and excellent delivery speed."
                <div class="mt-4 flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1541534401786-2077eed87a72?auto=format&fit=crop&w=200&q=80" alt="Client portrait" class="h-10 w-10 rounded-full object-cover">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Mariam Khan</p>
                        <p class="text-xs text-slate-500">Operations Manager, Nexa Retail</p>
                    </div>
                </div>
            </blockquote>
            <blockquote class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
                "They transformed our ideas into a reliable and scalable product."
                <div class="mt-4 flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80" alt="Client portrait" class="h-10 w-10 rounded-full object-cover">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Omar Siddiqui</p>
                        <p class="text-xs text-slate-500">Director, Prime Medics</p>
                    </div>
                </div>
            </blockquote>
            <blockquote class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
                "Professional execution with strong business understanding."
                <div class="mt-4 flex items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1557862921-37829c790f19?auto=format&fit=crop&w=200&q=80" alt="Client portrait" class="h-10 w-10 rounded-full object-cover">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Tariq Mahmood</p>
                        <p class="text-xs text-slate-500">Founder, Atlas Build</p>
                    </div>
                </div>
            </blockquote>
        </div>
    </section>

    <section class="mt-14 rounded-3xl border border-slate-200 bg-white p-8 lg:p-10">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-slate-900">Certifications & Industry Affiliations</h2>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">Verified Standards</span>
        </div>
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                <p class="text-sm font-semibold text-slate-900">ISO 27001</p>
                <p class="mt-1 text-xs text-slate-500">Information Security Practices</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                <p class="text-sm font-semibold text-slate-900">AWS Partner</p>
                <p class="mt-1 text-xs text-slate-500">Cloud & Infrastructure Expertise</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                <p class="text-sm font-semibold text-slate-900">Google Analytics</p>
                <p class="mt-1 text-xs text-slate-500">Data-Driven Product Optimization</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                <p class="text-sm font-semibold text-slate-900">PMI Aligned</p>
                <p class="mt-1 text-xs text-slate-500">Structured Project Delivery</p>
            </div>
        </div>
    </section>

    <section class="mt-14 rounded-3xl border border-indigo-200 bg-gradient-to-r from-indigo-50 to-cyan-50 p-8 lg:flex lg:items-center lg:justify-between lg:p-10">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Ready to build your next digital product?</h2>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600">Whether you need a high-performing website, a custom business platform, or an eCommerce solution, our team is ready to help you launch with confidence.</p>
        </div>
        <div class="mt-6 flex flex-wrap items-center gap-3 lg:mt-0">
            <a href="{{ route('contact') }}" class="inline-flex rounded-full bg-indigo-600 px-6 py-3 text-sm font-medium text-white transition hover:-translate-y-0.5 hover:bg-indigo-500">Get a Free Consultation</a>
            <a href="{{ route('portfolio') }}" class="inline-flex rounded-full border border-indigo-200 bg-white px-6 py-3 text-sm font-medium text-indigo-700 transition hover:-translate-y-0.5 hover:bg-indigo-50">View Case Studies</a>
        </div>
    </section>
</x-frontend-layout>
