<?php

namespace App\Http\Controllers;

class LanguageController extends Controller
{
    private const SUPPORTED_LOCALES = ['en', 'ar'];

    public function switch(string $locale)
    {
        if (in_array($locale, self::SUPPORTED_LOCALES)) {
            session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}
