<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Admin Dashboard</h2>
                <p class="mt-1 text-sm text-slate-400">Monitor site content, media, and activity at a glance.</p>
            </div>
            <span class="rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-200">System Online</span>
        </div>
    </x-slot>
    <div class="mx-auto max-w-7xl space-y-6 py-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach($stats as $label => $value)
                <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5 shadow-lg shadow-indigo-950/30 transition hover:-translate-y-1 hover:border-indigo-400/30">
                    <p class="text-xs uppercase tracking-wider text-slate-400 capitalize">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold text-white">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
