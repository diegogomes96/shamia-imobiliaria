<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Country;
use App\Models\City;
use App\Models\Setting;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $properties = Property::published()
            ->available()
            ->with(['country', 'city', 'images'])
            ->orderBy('highlight', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $countries = Country::all();

        return view('site.properties.index', compact('settings', 'properties', 'countries'));
    }

    public function show($slug)
    {
        $settings = Setting::first();
        $property = Property::where('slug', $slug)
            ->with(['country', 'city', 'images'])
            ->firstOrFail();

        $relatedProperties = Property::published()
            ->available()
            ->where('country_id', $property->country_id)
            ->where('id', '!=', $property->id)
            ->with(['country', 'city', 'images'])
            ->take(3)
            ->get();

        return view('site.properties.show', compact('settings', 'property', 'relatedProperties'));
    }

    public function byCountry($slug, Request $request)
    {
        $settings = Setting::first();
        $country = Country::where('slug', $slug)->firstOrFail();
        
        $query = Property::with(['country', 'city', 'images'])
            ->where('country_id', $country->id)
            ->published()
            ->latest('published_at');

        // Filtros
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        if ($request->filled('min_area')) {
            $query->where('area_m2', '>=', $request->min_area);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $properties = $query->paginate(12);
        $cities = City::where('country_id', $country->id)->orderBy('name')->get();

        return view('site.properties.by-country', compact('settings', 'country', 'properties', 'cities'));
    }
}

