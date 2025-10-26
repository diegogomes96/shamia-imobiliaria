<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /**
     * Lista todos os parceiros
     */
    public function index()
    {
        $partners = Partner::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.partners.index', compact('partners'));
    }

    /**
     * Exibe formulário de criação
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * Salva novo parceiro
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'nullable|url|max:255'
        ]);

        // Upload do logo
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
            $validated['logo'] = $logoPath;
        }

        $validated['active'] = $request->has('active');

        Partner::create($validated);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Parceiro criado com sucesso!');
    }

    /**
     * Exibe formulário de edição
     */
    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Atualiza parceiro
     */
    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'nullable|url|max:255'
        ]);

        // Upload do novo logo (se houver)
        if ($request->hasFile('logo')) {
            // Deleta logo antigo
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            
            $logoPath = $request->file('logo')->store('partners', 'public');
            $validated['logo'] = $logoPath;
        }

        $validated['active'] = $request->has('active');

        $partner->update($validated);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Parceiro atualizado com sucesso!');
    }

    /**
     * Deleta parceiro
     */
    public function destroy(Partner $partner)
    {
        // Deleta logo
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Parceiro deletado com sucesso!');
    }

    /**
     * Alterna status ativo/inativo
     */
    public function toggleActive(Partner $partner)
    {
        $partner->update([
            'active' => !$partner->active
        ]);

        $status = $partner->active ? 'ativado' : 'desativado';
        
        return redirect()->route('admin.partners.index')
            ->with('success', "Parceiro {$status} com sucesso!");
    }
}

