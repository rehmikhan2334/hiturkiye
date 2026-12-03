<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $request = request();

        // Behind an https proxy (Codespaces, Cloudflare, live hosting) always build https URLs.
        if ($request->header('X-Forwarded-Proto') === 'https' || app()->environment('production')) {
            URL::forceScheme('https');
        }

        // Default language from the first URL segment (also used by the 404 page).
        $segment = $request->segment(1);
        $locale = array_key_exists((string) $segment, config('locales.supported')) ? $segment : config('locales.default');
        App::setLocale($locale);
        \Carbon\Carbon::setLocale($locale);
        URL::defaults(['locale' => $locale]);
    }
}
