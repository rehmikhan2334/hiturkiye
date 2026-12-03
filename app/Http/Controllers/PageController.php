<?php

namespace App\Http\Controllers;

use App\Support\SiteData;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', ['testimonials' => SiteData::testimonials()]);
    }

    public function faq()
    {
        return view('pages.faq', ['faqs' => SiteData::faqs()]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // Demo: here you can send an email or store the enquiry in the database.
        return back()->with('success', __('Thank you! Your message has been sent. Our team will reply within 24 hours.'));
    }

    public function newsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        return back()->with('success', __('You are subscribed to the Türkiye briefing!'));
    }
}
