<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function index() { return view('admin.translations.index', ['items' => Translation::latest()->paginate(30)]); }
    public function create() { return view('admin.translations.create'); }
    public function edit(Translation $translation) { return view('admin.translations.edit', compact('translation')); }
    public function destroy(Translation $translation) { $translation->delete(); return back()->with('success', 'Deleted.'); }
    public function store(Request $request) { Translation::create($this->validated($request)); return redirect()->route('admin.translations.index')->with('success', 'Created.'); }
    public function update(Request $request, Translation $translation) { $translation->update($this->validated($request, $translation->id)); return redirect()->route('admin.translations.index')->with('success', 'Updated.'); }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'locale' => ['required', 'string', 'max:10'],
            'translation_key' => ['required', 'string', 'max:255'],
            'translation_value' => ['nullable', 'string'],
        ]);
    }
}
