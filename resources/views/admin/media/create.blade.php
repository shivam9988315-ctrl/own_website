<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl">Upload Media</h2></x-slot>
<form class="p-6 max-w-xl mx-auto" action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">@csrf
<input type="file" name="file" required><button class="ml-3">Upload</button>
</form></x-app-layout>
