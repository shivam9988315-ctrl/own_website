<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Edit Blog Post</h2></x-slot>
<form class="p-6 max-w-4xl mx-auto space-y-2" method="POST" action="{{ route('admin.blog-posts.update',$post) }}">@csrf @method('PUT')
<input class="w-full" name="locale" value="{{ $post->locale }}"><input class="w-full" name="title" value="{{ $post->title }}"><input class="w-full" name="slug" value="{{ $post->slug }}"><textarea class="w-full" name="content" rows="10">{{ $post->content }}</textarea><button>Update</button>
</form></x-app-layout>
