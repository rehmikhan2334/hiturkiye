<?php

namespace App\Http\Controllers;

use App\Support\SiteData;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'categories' => SiteData::categories(),
            'cities' => SiteData::cities(),
            'providers' => SiteData::providers()->take(6),
            'events' => SiteData::events()->take(3),
            'interests' => SiteData::interests(),
            'testimonials' => SiteData::testimonials(),
        ]);
    }
}
