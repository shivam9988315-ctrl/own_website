<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Service</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.services.update',$service) }}">@csrf @method('PUT')
<input class="w-full" name="locale" value="{{ $service->locale }}"><input class="w-full" name="title" value="{{ $service->title }}"><input class="w-full" name="slug" value="{{ $service->slug }}"><textarea class="w-full" name="summary">{{ $service->summary }}</textarea><textarea class="w-full" name="description">{{ $service->description }}</textarea><button>Update</button>
</form></x-app-layout>
