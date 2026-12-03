<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /** "/" → redirect to the visitor's language (saved choice, then browser language). */
    public function redirect(Request $request)
    {
        $supported = array_keys(config('locales.supported'));
        $locale = $request->session()->get('locale')
            ?? $request->getPreferredLanguage($supported)
            ?? config('locales.default');

        if (! in_array($locale, $supported, true)) {
            $locale = config('locales.default');
        }

        return redirect()->route('home', ['locale' => $locale]);
    }
}
