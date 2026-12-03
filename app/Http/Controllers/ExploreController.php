<?php

namespace App\Http\Controllers;

use App\Support\SiteData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $category = $request->query('category');
        $city = $request->query('city');

        $providers = SiteData::providers()
            ->when($category, fn ($c) => $c->where('category', $category))
            ->when($city, fn ($c) => $c->where('city', $city))
            ->when($q !== '', function ($c) use ($q) {
                return $c->filter(function ($p) use ($q) {
                    $haystack = Str::lower($p['name'].' '.$p['description'].' '.implode(' ', $p['tags']).' '.$p['city'].' '.$p['category']);
                    foreach (preg_split('/\s+/', Str::lower($q)) as $word) {
                        if (strlen($word) > 2 && Str::contains($haystack, $word)) {
                            return true;
                        }
                    }

                    return false;
                });
            })
            ->values();

        return view('pages.explore', [
            'providers' => $providers,
            'categories' => SiteData::categories(),
            'cities' => SiteData::cities(),
            'q' => $q,
            'activeCategory' => $category,
            'activeCity' => $city,
        ]);
    }

    public function services()
    {
        return view('pages.services', ['categories' => SiteData::categories()]);
    }
}
