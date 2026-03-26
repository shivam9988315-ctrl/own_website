<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Portfolio Item</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.portfolio.update',$item) }}">@csrf @method('PUT')
<input class="w-full" name="locale" value="{{ $item->locale }}"><input class="w-full" name="title" value="{{ $item->title }}"><input class="w-full" name="slug" value="{{ $item->slug }}"><textarea class="w-full" name="summary">{{ $item->summary }}</textarea><textarea class="w-full" name="description">{{ $item->description }}</textarea><button>Update</button>
</form></x-app-layout>
