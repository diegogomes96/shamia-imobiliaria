@extends('layouts.admin')

@section('title', 'Seção Sobre')

{{-- 
    VIEW: Editar Seção Sobre
    
    MUDANÇA: Agora usa $about (Model About) ao invés de $settings
    MOTIVO: Separação de responsabilidades - About é específico para biografia
--}}

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Editar Seção Sobre</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- COLUNA ESQUERDA: Textos e Estatísticas -->
                        <div class="col-md-8">
                            <h6 class="text-primary mb-3"><i class="bi bi-text-paragraph"></i> Informações Textuais</h6>
                            
                            {{-- TÍTULO PRINCIPAL --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Título Principal *</label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title', $about->title) }}" 
                                       placeholder="Shâmia Mendes Consultoria Imobiliária">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Ex: "Shâmia Mendes Consultoria Imobiliária"</small>
                            </div>

                            {{-- SUBTÍTULO --}}
                            <div class="mb-3">
                                <label for="subtitle" class="form-label">Subtítulo</label>
                                <input type="text" 
                                       class="form-control @error('subtitle') is-invalid @enderror" 
                                       id="subtitle" 
                                       name="subtitle" 
                                       value="{{ old('subtitle', $about->subtitle) }}" 
                                       placeholder="Consultoria Imobiliária Internacional">
                                @error('subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Ex: "Consultoria Imobiliária Internacional"</small>
                            </div>

                            {{-- BIOGRAFIA/CONTEÚDO --}}
                            <div class="mb-3">
                                <label for="content" class="form-label">Biografia / Texto Completo *</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                          id="content" 
                                          name="content" 
                                          rows="12">{{ old('content', $about->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="bi bi-lightbulb"></i> Descreva sua história, experiência, diferenciais e missão.
                                </small>
                            </div>

                            <hr class="my-4">

                            {{-- ESTATÍSTICAS --}}
                            <h6 class="text-primary mb-3"><i class="bi bi-graph-up"></i> Estatísticas</h6>
                            
                            <div class="row">
                                {{-- ANOS DE EXPERIÊNCIA --}}
                                <div class="col-md-4 mb-3">
                                    <label for="years_experience" class="form-label">Anos de Experiência</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="years_experience" 
                                           name="years_experience" 
                                           value="{{ old('years_experience', $about->years_experience) }}" 
                                           placeholder="10"
                                           min="0">
                                    <small class="text-muted">Ex: 10, 15, 20</small>
                                </div>

                                {{-- PAÍSES DE ATUAÇÃO --}}
                                <div class="col-md-4 mb-3">
                                    <label for="countries_count" class="form-label">Países de Atuação</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="countries_count" 
                                           name="countries_count" 
                                           value="{{ old('countries_count', $about->countries_count) }}" 
                                           placeholder="3"
                                           min="0">
                                    <small class="text-muted">Ex: 3 (Brasil, Portugal, EUA)</small>
                                </div>

                                {{-- CLIENTES ATENDIDOS --}}
                                <div class="col-md-4 mb-3">
                                    <label for="clients_count" class="form-label">Clientes Atendidos</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="clients_count" 
                                           name="clients_count" 
                                           value="{{ old('clients_count', $about->clients_count) }}" 
                                           placeholder="500"
                                           min="0">
                                    <small class="text-muted">Ex: 500, 1000+</small>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- STATUS ATIVO --}}
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="active" 
                                       name="active" 
                                       value="1"
                                       {{ old('active', $about->active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="active">
                                    Seção ativa no site
                                </label>
                                <small class="d-block text-muted">Se desativado, a seção "Sobre" não aparecerá no site</small>
                            </div>
                        </div>

                        <!-- COLUNA DIREITA: Imagens -->
                        <div class="col-md-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-images"></i> Imagens</h6>
                            
                            {{-- FOTO DE PERFIL --}}
                            <div class="mb-4">
                                <label for="profile_image" class="form-label">Foto de Perfil Principal</label>
                                
                                @if($about->profile_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $about->profile_image) }}" 
                                             alt="Foto de Perfil" 
                                             class="img-thumbnail" 
                                             style="max-width: 100%; height: auto;">
                                    </div>
                                @else
                                    <div class="mb-2 text-center p-4 bg-light border rounded">
                                        <i class="bi bi-person-circle" style="font-size: 4rem; color: #ccc;"></i>
                                        <p class="text-muted mb-0 mt-2">Nenhuma foto</p>
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('profile_image') is-invalid @enderror" 
                                       id="profile_image" 
                                       name="profile_image" 
                                       accept="image/*">
                                @error('profile_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Foto profissional (recomendado: 800x800px)</small>
                            </div>

                            {{-- GALERIA --}}
                            <div class="mb-3">
                                <label for="gallery" class="form-label">Galeria de Imagens</label>
                                
                                @if($about->gallery && count($about->gallery) > 0)
                                    <div class="row g-2 mb-3">
                                        @foreach($about->gallery as $image)
                                            <div class="col-6">
                                                <div class="position-relative">
                                                    <img src="{{ asset('storage/' . $image) }}" 
                                                         alt="Galeria" 
                                                         class="img-thumbnail" 
                                                         style="width: 100%; height: 120px; object-fit: cover;">
                                                    <button type="button" 
                                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                                            onclick="removeGalleryImage('{{ $image }}')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="mb-2 text-center p-3 bg-light border rounded">
                                        <i class="bi bi-images" style="font-size: 2rem; color: #ccc;"></i>
                                        <p class="text-muted mb-0 mt-1 small">Nenhuma imagem</p>
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('gallery') is-invalid @enderror" 
                                       id="gallery" 
                                       name="gallery[]" 
                                       accept="image/*" 
                                       multiple>
                                @error('gallery')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Selecione múltiplas imagens (máx: 4)</small>
                            </div>

                            {{-- DICAS --}}
                            <div class="alert alert-info small">
                                <i class="bi bi-info-circle"></i> 
                                <strong>Dicas:</strong>
                                <ul class="mb-0 mt-2 ps-3">
                                    <li>Use fotos profissionais</li>
                                    <li>Mostre você em ação</li>
                                    <li>Fotos com clientes</li>
                                    <li>Eventos e propriedades</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- BOTÃO SALVAR --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <i class="bi bi-eye"></i> Este conteúdo será exibido na seção "Sobre" do site público.
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-lg"></i> Salvar Alterações
                        </button>
                    </div>

                    {{-- Hidden inputs para remover imagens da galeria --}}
                    <div id="remove-gallery-container"></div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
/**
 * Remove uma imagem da galeria
 * 
 * LÓGICA:
 * 1. Confirma com o usuário
 * 2. Adiciona um campo hidden com o caminho da imagem
 * 3. Submete o formulário
 */
function removeGalleryImage(imagePath) {
    if (confirm('Tem certeza que deseja remover esta imagem?')) {
        const container = document.getElementById('remove-gallery-container');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'remove_gallery_images[]';
        input.value = imagePath;
        container.appendChild(input);
        
        // Submeter o formulário
        document.querySelector('form').submit();
    }
}
</script>
@endpush
@endsection

