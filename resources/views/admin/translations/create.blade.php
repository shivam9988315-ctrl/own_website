<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Create Translation</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.translations.store') }}">@csrf
<input class="w-full" name="locale" value="en"><input class="w-full" name="translation_key" placeholder="nav.home"><textarea class="w-full" name="translation_value"></textarea><button>Save</button>
</form></x-app-layout>
