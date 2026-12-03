<?php

namespace App\Http\Controllers;

use App\Support\SiteData;

class ProviderController extends Controller
{
    public function show(string $slug)
    {
        $provider = SiteData::provider($slug) ?? abort(404);

        return view('pages.providers.show', [
            'provider' => $provider,
            'category' => SiteData::category($provider['category']),
            'city' => SiteData::city($provider['city']),
            'similar' => SiteData::providers()
                ->where('slug', '!=', $slug)
                ->sortByDesc(fn ($p) => ($p['category'] === $provider['category']) * 2 + ($p['city'] === $provider['city']))
                ->take(3),
        ]);
    }
}
