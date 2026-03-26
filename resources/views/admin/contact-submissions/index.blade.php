<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Contact Submissions</h2></x-slot>
<div class="p-6 bg-white max-w-7xl mx-auto mt-6 rounded shadow space-y-3">
@foreach($items as $item)
<article class="border rounded p-3">
    <p class="font-semibold">{{ $item->name }} ({{ $item->email }})</p>
    <p>{{ $item->message }}</p>
</article>
@endforeach
{{ $items->links() }}
</div></x-app-layout>
