<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Translation</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.translations.update',$translation) }}">@csrf @method('PUT')
<input class="w-full" name="locale" value="{{ $translation->locale }}"><input class="w-full" name="translation_key" value="{{ $translation->translation_key }}"><textarea class="w-full" name="translation_value">{{ $translation->translation_value }}</textarea><button>Update</button>
</form></x-app-layout>
