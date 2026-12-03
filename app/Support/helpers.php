<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('locale_url')) {
    /** Same page URL in another language (used by the language switcher). */
    function locale_url(string $locale): string
    {
        $route = request()->route();

        if ($route && $route->getName()) {
            $params = array_merge($route->parameters(), ['locale' => $locale]);
            $url = route($route->getName(), $params);
            $query = request()->getQueryString();

            return $query ? $url.'?'.$query : $url;
        }

        return url('/'.$locale);
    }
}

if (! function_exists('locale_dir')) {
    function locale_dir(): string
    {
        return config('locales.supported.'.app()->getLocale().'.dir', 'ltr');
    }
}
