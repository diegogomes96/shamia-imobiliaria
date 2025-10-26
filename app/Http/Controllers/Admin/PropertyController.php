<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with(['country', 'city', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $countries = Country::all();
        $cities = City::all();

        return view('admin.properties.create', compact('countries', 'cities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area_m2' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,sold,reserved',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'financing_link_us' => 'nullable|url',
            'published_at' => 'nullable|date',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['highlight'] = $request->has('highlight') ? 1 : 0;

        $property = Property::create($validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Imóvel cadastrado com sucesso!');
    }

    public function edit(Property $property)
    {
        $countries = Country::all();
        $cities = City::all();
        $property->load('images');

        return view('admin.properties.edit', compact('property', 'countries', 'cities'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area_m2' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,sold,reserved',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'financing_link_us' => 'nullable|url',
            'published_at' => 'nullable|date',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['highlight'] = $request->has('highlight') ? 1 : 0;

        $property->update($validated);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $currentMaxOrder = $property->images()->max('sort_order') ?? -1;
            
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $path,
                    'sort_order' => $currentMaxOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Imóvel atualizado com sucesso!');
    }

    public function destroy(Property $property)
    {
        // Delete all images from storage
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Imóvel excluído com sucesso!');
    }

    public function deleteImage($imageId)
    {
        $image = PropertyImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return response()->json(['success' => true]);
    }
}

