<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $data = $request->validate([
            'locale' => ['required', 'string', 'max:10'],
        ]);

        $exists = Language::query()
            ->where('code', $data['locale'])
            ->where('is_active', true)
            ->exists();

        if ($exists) {
            session(['locale' => $data['locale']]);
        }

        return back();
    }
}
