<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Admin Dashboard</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto space-y-6">
        <div class="grid md:grid-cols-5 gap-4">
            @foreach($stats as $label => $value)
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm text-gray-500 capitalize">{{ $label }}</p>
                    <p class="text-2xl font-bold">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
