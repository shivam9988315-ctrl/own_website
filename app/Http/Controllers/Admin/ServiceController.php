<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index() { return view('admin.services.index', ['items' => Service::latest()->paginate(20)]); }
    public function create() { return view('admin.services.create'); }
    public function edit(Service $service) { return view('admin.services.edit', compact('service')); }
    public function destroy(Service $service) { $service->delete(); return back()->with('success', 'Deleted.'); }
    public function store(Request $request) { Service::create($this->validated($request)); return redirect()->route('admin.services.index')->with('success', 'Created.'); }
    public function update(Request $request, Service $service) { $service->update($this->validated($request, $service->id)); return redirect()->route('admin.services.index')->with('success', 'Updated.'); }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'locale' => ['required', 'string', 'max:10'], 'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:services,slug'.($id ? ','.$id : '')],
            'summary' => ['nullable', 'string'], 'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'], 'sort_order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'], 'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'], 'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'], 'og_description' => ['nullable', 'string'], 'og_image' => ['nullable', 'string', 'max:255'],
        ]) + ['is_published' => $request->boolean('is_published')];
    }
}
