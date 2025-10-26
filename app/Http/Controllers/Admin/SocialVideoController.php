<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialVideo;
use Illuminate\Http\Request;

class SocialVideoController extends Controller
{
    public function index()
    {
        $videos = SocialVideo::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|in:instagram,tiktok,youtube',
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        SocialVideo::create($validated);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Vídeo cadastrado com sucesso!');
    }

    public function edit(SocialVideo $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, SocialVideo $video)
    {
        $validated = $request->validate([
            'platform' => 'required|in:instagram,tiktok,youtube',
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        $video->update($validated);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Vídeo atualizado com sucesso!');
    }

    public function destroy(SocialVideo $video)
    {
        $video->delete();

        return redirect()->route('admin.videos.index')
            ->with('success', 'Vídeo excluído com sucesso!');
    }
}

