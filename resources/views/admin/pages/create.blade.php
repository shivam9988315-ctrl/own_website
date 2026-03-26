<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Create Page</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.pages.store') }}">@csrf
    <input class="w-full" name="key" placeholder="home/about/..."><input class="w-full" name="locale" value="en"><input class="w-full" name="title" placeholder="Title"><input class="w-full" name="slug" placeholder="Slug">
    <textarea class="w-full" name="content" rows="8"></textarea><label><input type="checkbox" name="is_published" value="1" checked> Published</label><button>Save</button>
</form></x-app-layout>
