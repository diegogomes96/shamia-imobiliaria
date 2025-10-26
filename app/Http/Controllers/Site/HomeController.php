<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Country;
use App\Models\Partner;
use App\Models\SocialVideo;
use App\Models\Curiosity;
use App\Models\Setting;
use App\Models\About;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $about = About::where('active', 1)->first();
        $countries = Country::withCount('properties')->get();
        $highlightedProperties = Property::published()
            ->highlighted()
            ->available()
            ->with(['country', 'city', 'images'])
            ->take(6)
            ->get();
        
        $partners = Partner::active()->get();
        $videos = SocialVideo::active()->get();
        $curiosities = Curiosity::active()->take(3)->get();

        return view('site.home', compact(
            'settings',
            'about',
            'countries',
            'highlightedProperties',
            'partners',
            'videos',
            'curiosities'
        ));
    }
}

