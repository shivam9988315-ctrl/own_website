<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index() { return view('admin.blog-posts.index', ['items' => BlogPost::latest()->paginate(20)]); }
    public function create() { return view('admin.blog-posts.create'); }
    public function edit(BlogPost $blog_post) { return view('admin.blog-posts.edit', ['post' => $blog_post]); }
    public function destroy(BlogPost $blog_post) { $blog_post->delete(); return back()->with('success', 'Deleted.'); }
    public function store(Request $request) { BlogPost::create($this->validated($request)); return redirect()->route('admin.blog-posts.index')->with('success', 'Created.'); }
    public function update(Request $request, BlogPost $blog_post) { $blog_post->update($this->validated($request, $blog_post->id)); return redirect()->route('admin.blog-posts.index')->with('success', 'Updated.'); }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'locale' => ['required', 'string', 'max:10'], 'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_posts,slug'.($id ? ','.$id : '')],
            'author_name' => ['nullable', 'string', 'max:255'], 'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'string', 'max:255'], 'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'], 'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'], 'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'], 'og_description' => ['nullable', 'string'], 'og_image' => ['nullable', 'string', 'max:255'],
        ]) + ['is_published' => $request->boolean('is_published')];
    }
}
