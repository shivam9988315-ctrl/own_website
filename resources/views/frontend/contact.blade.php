<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <section class="grid gap-8 lg:grid-cols-2">
        <div>
            <h1 class="text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $page->title ?? 'Contact' }}</h1>
            <p class="mt-4 text-slate-600">Tell us about your project, goals, and timeline. Our team will get back to you quickly.</p>
            <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
                <p>Email: {{ $settings->company_email ?? 'contact@webnova.com' }}</p>
                <p class="mt-2">Phone: {{ $settings->company_phone ?? '+92 300 1234567' }}</p>
                <p class="mt-2">Address: {{ $settings->company_address ?? 'Business District, Lahore, Pakistan' }}</p>
                <p class="mt-2">Live Chat: Available Mon-Sat, 9:00 AM - 7:00 PM</p>
            </div>
        </div>
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 lg:p-8">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Full Name</label>
                <input id="name" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="name" placeholder="Enter your full name" required>
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Work Email</label>
                <input id="email" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="email" type="email" placeholder="you@company.com" required>
            </div>
            <div>
                <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">Phone Number</label>
                <input id="phone" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="phone" placeholder="+92 300 1234567">
            </div>
            <div>
                <label for="subject" class="mb-2 block text-sm font-medium text-slate-700">Subject</label>
                <input id="subject" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="subject" placeholder="How can we help you?">
            </div>
            <div>
                <label for="message" class="mb-2 block text-sm font-medium text-slate-700">Project Details</label>
                <textarea id="message" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-400 focus:outline-none" name="message" rows="5" placeholder="Share your goals, timeline, and key requirements." required></textarea>
            </div>
            <button class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white transition hover:bg-indigo-500">Send Message</button>
            <p class="text-xs text-slate-500">Your information is secure and never shared with third parties. We respond within 24 hours.</p>
        </form>
    </section>

    <section class="mt-14 rounded-3xl border border-slate-200 bg-white p-6 lg:p-8">
        <h2 class="text-2xl font-semibold text-slate-900">Our Location</h2>
        <p class="mt-2 text-sm text-slate-600">Visit us at our Lahore office or schedule a remote discovery call with our team.</p>
        <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
            <iframe
                title="WebNova Technologies location map"
                src="https://maps.google.com/maps?q=Business%20District%20Lahore%20Pakistan&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="h-72 w-full"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
</x-frontend-layout>
