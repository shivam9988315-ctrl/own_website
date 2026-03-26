<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Create Blog Post</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.blog-posts.store') }}">@csrf
<input class="w-full" name="locale" value="en"><input class="w-full" name="title"><input class="w-full" name="slug"><textarea class="w-full" name="content" rows="10"></textarea><button>Save</button>
</form></x-app-layout>
