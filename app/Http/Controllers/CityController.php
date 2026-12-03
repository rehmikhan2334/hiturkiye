<?php

namespace App\Http\Controllers;

use App\Support\SiteData;

class CityController extends Controller
{
    public function index()
    {
        return view('pages.cities.index', ['cities' => SiteData::cities()]);
    }

    public function show(string $slug)
    {
        $city = SiteData::city($slug) ?? abort(404);

        return view('pages.cities.show', [
            'city' => $city,
            'providers' => SiteData::providers()->where('city', $slug)->values(),
            'events' => SiteData::events()->where('city', $slug)->values(),
            'otherCities' => SiteData::cities()->where('slug', '!=', $slug)->take(3),
        ]);
    }
}
