<?php

namespace App\Http\Controllers;

use App\Support\SiteData;

class EventController extends Controller
{
    public function index()
    {
        return view('pages.events.index', [
            'events' => SiteData::events()->sortBy('date')->values(),
            'types' => SiteData::events()->pluck('type')->unique()->values(),
        ]);
    }

    public function show(string $slug)
    {
        $event = SiteData::event($slug) ?? abort(404);

        return view('pages.events.show', [
            'event' => $event,
            'city' => SiteData::city($event['city']),
            'more' => SiteData::events()->where('slug', '!=', $slug)->take(3),
        ]);
    }
}
