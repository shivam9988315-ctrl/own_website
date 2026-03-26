<x-app-layout>
    <x-slot name="header"><div class="flex justify-between"><h2 class="font-semibold text-xl">Pages</h2><a href="{{ route('admin.pages.create') }}">New</a></div></x-slot>
    <div class="p-6 max-w-7xl mx-auto bg-white mt-6 rounded shadow">
        <table class="w-full text-sm"><tr><th>Key</th><th>Locale</th><th>Title</th><th></th></tr>
            @foreach($items as $item)<tr class="border-t"><td>{{ $item->key }}</td><td>{{ $item->locale }}</td><td>{{ $item->title }}</td><td><a href="{{ route('admin.pages.edit',$item) }}">Edit</a></td></tr>@endforeach
        </table>{{ $items->links() }}
    </div>
</x-app-layout>
