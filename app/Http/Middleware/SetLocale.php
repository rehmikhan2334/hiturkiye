<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');
        $supported = array_keys(config('locales.supported'));

        if (! in_array($locale, $supported, true)) {
            $locale = config('locales.default');
        }

        App::setLocale($locale);
        \Carbon\Carbon::setLocale($locale);
        URL::defaults(['locale' => $locale]);
        $request->session()->put('locale', $locale);

        // Controllers don't need the {locale} parameter.
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
