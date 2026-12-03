<?php

namespace App\Providers;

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
        // Behind an https proxy (Codespaces, Cloudflare, live hosting) always build https URLs.
        $request = request();
        if ($request->header('X-Forwarded-Proto') === 'https' || app()->environment('production')) {
            URL::forceScheme('https');
        }

    }
}
