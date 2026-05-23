<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'locale' => ['required', 'string', 'in:' . implode(',', array_keys(config('locales.supported', [])))],
        ]);

        $locale = $request->input('locale');

        session(['locale' => $locale]);

        if (Auth::check()) {
            Auth::user()->update(['preferred_locale' => $locale]);
        }

        return redirect()->back();
    }
}
