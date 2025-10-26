<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::withCount(['cities', 'properties'])->get();
        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('countries', 'public');
        }

        Country::create($validated);

        return redirect()->route('admin.countries.index')
            ->with('success', 'País cadastrado com sucesso!');
    }

    public function edit(Country $country)
    {
        $cities = $country->cities;
        return view('admin.countries.edit', compact('country', 'cities'));
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($country->image) {
                Storage::disk('public')->delete($country->image);
            }
            $validated['image'] = $request->file('image')->store('countries', 'public');
        }

        $country->update($validated);

        return redirect()->route('admin.countries.index')
            ->with('success', 'País atualizado com sucesso!');
    }

    public function destroy(Country $country)
    {
        if ($country->properties()->count() > 0) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Não é possível excluir um país com imóveis cadastrados!');
        }

        // Delete image if exists
        if ($country->image) {
            Storage::disk('public')->delete($country->image);
        }

        $country->delete();

        return redirect()->route('admin.countries.index')
            ->with('success', 'País excluído com sucesso!');
    }

    public function addCity(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['country_id'] = $country->id;

        City::create($validated);

        return redirect()->route('admin.countries.edit', $country)
            ->with('success', 'Cidade adicionada com sucesso!');
    }

    public function deleteCity(City $city)
    {
        if ($city->properties()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Não é possível excluir uma cidade com imóveis cadastrados!');
        }

        $city->delete();

        return redirect()->back()
            ->with('success', 'Cidade excluída com sucesso!');
    }
}

