<x-frontend-layout :meta-title="$page->meta_title ?? null" :meta-description="$page->meta_description ?? null">
    <h1 class="text-3xl font-bold mb-4">{{ $page->title ?? 'Contact' }}</h1>
    <form action="{{ route('contact.store') }}" method="POST" class="space-y-3 max-w-xl">
        @csrf
        <input class="w-full border rounded p-2" name="name" placeholder="Name" required>
        <input class="w-full border rounded p-2" name="email" type="email" placeholder="Email" required>
        <input class="w-full border rounded p-2" name="phone" placeholder="Phone">
        <input class="w-full border rounded p-2" name="subject" placeholder="Subject">
        <textarea class="w-full border rounded p-2" name="message" rows="5" placeholder="Message" required></textarea>
        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Send</button>
    </form>
</x-frontend-layout>
