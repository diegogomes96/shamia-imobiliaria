<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Curiosity;
use App\Models\Setting;

class CuriosityController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $curiosities = Curiosity::active()
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('site.curiosities.index', compact('settings', 'curiosities'));
    }

    public function show($id)
    {
        $settings = Setting::first();
        $curiosity = Curiosity::active()->findOrFail($id);
        
        // Buscar curiosidades relacionadas (mesma tag de país ou aleatórias)
        $relatedCuriosities = Curiosity::active()
            ->where('id', '!=', $curiosity->id)
            ->when($curiosity->country_tag, function($query) use ($curiosity) {
                $query->where('country_tag', $curiosity->country_tag);
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
        
        // Se não houver curiosidades relacionadas pela tag, buscar as mais recentes
        if ($relatedCuriosities->count() < 3) {
            $relatedCuriosities = Curiosity::active()
                ->where('id', '!=', $curiosity->id)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();
        }

        return view('site.curiosities.show', compact('settings', 'curiosity', 'relatedCuriosities'));
    }
}

