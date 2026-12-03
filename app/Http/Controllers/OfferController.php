<?php

namespace App\Http\Controllers;

use App\Support\SiteData;

class OfferController extends Controller
{
    public function index()
    {
        $offers = SiteData::offers()->map(function ($offer) {
            $offer['providerData'] = SiteData::provider($offer['provider']);

            return $offer;
        });

        return view('pages.offers', ['offers' => $offers]);
    }
}
