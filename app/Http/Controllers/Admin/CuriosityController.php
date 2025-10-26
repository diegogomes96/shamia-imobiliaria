<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curiosity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CuriosityController extends Controller
{
    public function index()
    {
        $curiosities = Curiosity::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.curiosities.index', compact('curiosities'));
    }

    public function create()
    {
        return view('admin.curiosities.create');
    }

    public function store(Request $request)
    {
        // Validate without 'active' field
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'country_tag' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle checkbox: if checked = 1, if not checked = 0
        $validated['active'] = $request->has('active') ? 1 : 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('curiosities', 'public');
        }

        // Create curiosity
        Curiosity::create($validated);

        return redirect()->route('admin.curiosities.index')
            ->with('success', 'Curiosidade cadastrada com sucesso!');
    }

    public function edit(Curiosity $curiosity)
    {
        return view('admin.curiosities.edit', compact('curiosity'));
    }

    public function update(Request $request, Curiosity $curiosity)
    {
        // Validate without 'active' field
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'country_tag' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle checkbox: if checked = 1, if not checked = 0
        $validated['active'] = $request->has('active') ? 1 : 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($curiosity->image) {
                Storage::disk('public')->delete($curiosity->image);
            }
            $validated['image'] = $request->file('image')->store('curiosities', 'public');
        }

        // Update curiosity
        $curiosity->update($validated);

        return redirect()->route('admin.curiosities.index')
            ->with('success', 'Curiosidade atualizada com sucesso!');
    }

    public function destroy(Curiosity $curiosity)
    {
        if ($curiosity->image) {
            Storage::disk('public')->delete($curiosity->image);
        }

        $curiosity->delete();

        return redirect()->route('admin.curiosities.index')
            ->with('success', 'Curiosidade excluída com sucesso!');
    }
}

