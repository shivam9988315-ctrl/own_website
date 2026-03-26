<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="grid gap-8 lg:grid-cols-2">
        <div>
            <h1 class="text-4xl font-semibold text-white lg:text-5xl">{{ $page->title ?? 'Contact' }}</h1>
            <p class="mt-4 text-slate-300">Tell us about your project, goals, and timeline. Our team will get back to you quickly.</p>
            <div class="mt-8 rounded-2xl border border-white/10 bg-slate-900 p-6 text-sm text-slate-300">
                <p>Email: {{ $settings->company_email ?? 'hello@company.com' }}</p>
                <p class="mt-2">Phone: {{ $settings->company_phone ?? '+000 000 0000' }}</p>
                <p class="mt-2">Address: {{ $settings->company_address ?? 'Business District, City' }}</p>
            </div>
        </div>
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 rounded-3xl border border-white/10 bg-slate-900 p-6 lg:p-8">
            @csrf
            <input class="w-full rounded-xl border border-white/15 bg-slate-800 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="name" placeholder="Name" required>
            <input class="w-full rounded-xl border border-white/15 bg-slate-800 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="email" type="email" placeholder="Email" required>
            <input class="w-full rounded-xl border border-white/15 bg-slate-800 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="phone" placeholder="Phone">
            <input class="w-full rounded-xl border border-white/15 bg-slate-800 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="subject" placeholder="Subject">
            <textarea class="w-full rounded-xl border border-white/15 bg-slate-800 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="message" rows="5" placeholder="Message" required></textarea>
            <button class="w-full rounded-xl bg-indigo-500 px-5 py-3 font-medium text-white transition hover:bg-indigo-400">Send Message</button>
        </form>
    </section>
</x-frontend-layout>
