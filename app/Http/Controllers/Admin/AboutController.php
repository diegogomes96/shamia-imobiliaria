<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller para gerenciar a seção "Sobre"
 * 
 * MUDANÇA: Agora usa o Model About (tabela abouts) ao invés de Settings
 * MOTIVO: Melhor organização - Settings é para configurações do site, About é para biografia
 */
class AboutController extends Controller
{
    /**
     * Exibe o formulário de edição
     * 
     * LÓGICA: Busca o primeiro registro de About ou cria um novo vazio
     */
    public function edit()
    {
        // firstOrCreate: Se não existir, cria um registro vazio
        $about = About::firstOrCreate([]);
        
        return view('admin.about.edit', compact('about'));
    }

    /**
     * Salva as alterações
     * 
     * LÓGICA:
     * 1. Valida os dados
     * 2. Faz upload das imagens (se houver)
     * 3. Salva no banco
     * 4. Redireciona com mensagem de sucesso
     */
    public function update(Request $request)
    {
        // 1. VALIDAÇÃO
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'profile_image' => 'nullable|image|max:2048',  // Máx 2MB
            'gallery.*' => 'nullable|image|max:2048',       // Cada imagem máx 2MB
            'years_experience' => 'nullable|integer|min:0',
            'countries_count' => 'nullable|integer|min:0',
            'clients_count' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        // Busca o registro ou cria novo
        $about = About::firstOrCreate([]);
        
        // 2. ATUALIZAR TEXTOS E ESTATÍSTICAS
        $about->title = $validated['title'] ?? '';
        $about->subtitle = $validated['subtitle'] ?? '';
        $about->content = $validated['content'] ?? '';
        $about->years_experience = $validated['years_experience'] ?? 0;
        $about->countries_count = $validated['countries_count'] ?? 0;
        $about->clients_count = $validated['clients_count'] ?? 0;
        $about->active = $request->has('active') ? 1 : 0;

        // 3. UPLOAD DA FOTO DE PERFIL
        if ($request->hasFile('profile_image')) {
            // Deletar imagem antiga se existir
            if ($about->profile_image && Storage::disk('public')->exists($about->profile_image)) {
                Storage::disk('public')->delete($about->profile_image);
            }
            
            // Salvar nova imagem na pasta 'about'
            $path = $request->file('profile_image')->store('about', 'public');
            $about->profile_image = $path;
        }

        // 4. UPLOAD DA GALERIA (múltiplas imagens)
        if ($request->hasFile('gallery')) {
            $gallery = $about->gallery ?? [];
            
            foreach ($request->file('gallery') as $image) {
                $path = $image->store('about/gallery', 'public');
                $gallery[] = $path;
            }
            
            $about->gallery = $gallery;
        }

        // 5. REMOVER IMAGENS DA GALERIA (se solicitado)
        if ($request->has('remove_gallery_images')) {
            $gallery = $about->gallery ?? [];
            $toRemove = $request->input('remove_gallery_images', []);
            
            foreach ($toRemove as $imagePath) {
                // Deletar do storage
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                // Remover do array
                $gallery = array_diff($gallery, [$imagePath]);
            }
            
            $about->gallery = array_values($gallery);
        }

        // 6. SALVAR NO BANCO
        $about->save();

        // 7. REDIRECIONAR COM SUCESSO
        return redirect()->route('admin.about.edit')
            ->with('success', 'Seção Sobre atualizada com sucesso!');
    }
}

