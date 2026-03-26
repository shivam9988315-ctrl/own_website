<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Page</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.pages.update',$page) }}">@csrf @method('PUT')
    <input class="w-full" name="key" value="{{ $page->key }}"><input class="w-full" name="locale" value="{{ $page->locale }}"><input class="w-full" name="title" value="{{ $page->title }}"><input class="w-full" name="slug" value="{{ $page->slug }}">
    <textarea class="w-full" name="content" rows="8">{{ $page->content }}</textarea><label><input type="checkbox" name="is_published" value="1" @checked($page->is_published)> Published</label><button>Update</button>
</form></x-app-layout>
