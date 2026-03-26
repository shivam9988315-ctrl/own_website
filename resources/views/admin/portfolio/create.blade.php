<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Create Portfolio Item</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.portfolio.store') }}">@csrf
<input class="w-full" name="locale" value="en"><input class="w-full" name="title"><input class="w-full" name="slug"><textarea class="w-full" name="summary"></textarea><textarea class="w-full" name="description"></textarea><button>Save</button>
</form></x-app-layout>
