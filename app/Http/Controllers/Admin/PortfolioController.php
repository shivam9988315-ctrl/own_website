<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index() { return view('admin.portfolio.index', ['items' => PortfolioItem::latest()->paginate(20)]); }
    public function create() { return view('admin.portfolio.create'); }
    public function edit(PortfolioItem $portfolio) { return view('admin.portfolio.edit', ['item' => $portfolio]); }
    public function destroy(PortfolioItem $portfolio) { $portfolio->delete(); return back()->with('success', 'Deleted.'); }
    public function store(Request $request) { PortfolioItem::create($this->validated($request)); return redirect()->route('admin.portfolio.index')->with('success', 'Created.'); }
    public function update(Request $request, PortfolioItem $portfolio) { $portfolio->update($this->validated($request, $portfolio->id)); return redirect()->route('admin.portfolio.index')->with('success', 'Updated.'); }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'locale' => ['required', 'string', 'max:10'], 'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:portfolio_items,slug'.($id ? ','.$id : '')],
            'summary' => ['nullable', 'string'], 'description' => ['nullable', 'string'], 'client_name' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'string', 'max:255'], 'image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'], 'is_published' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'], 'meta_description' => ['nullable', 'string'], 'meta_keywords' => ['nullable', 'string', 'max:255'],
        ]) + ['is_published' => $request->boolean('is_published')];
    }
}
