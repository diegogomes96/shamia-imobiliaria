@extends('layouts.admin')

@section('title', 'Editar Parceiro')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-pencil-square"></i> Editar Parceiro
        </h1>
        <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informações do Parceiro</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nome do Parceiro <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $partner->name) }}" 
                                   required
                                   placeholder="Ex: Empresa XYZ">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="logo" class="form-label">
                                Logo
                            </label>
                            
                            <!-- Logo atual -->
                            <div class="mb-2">
                                <p class="mb-2"><strong>Logo Atual:</strong></p>
                                <img src="{{ $partner->logo_url }}" 
                                     alt="{{ $partner->name }}" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px;">
                            </div>

                            <input type="file" 
                                   class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" 
                                   name="logo" 
                                   accept="image/*"
                                   onchange="previewLogo(event)">
                            <small class="text-muted">Deixe em branco para manter a logo atual. Formatos aceitos: JPG, PNG, GIF, SVG (máx. 2MB)</small>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Preview da nova logo -->
                            <div id="logoPreview" class="mt-3" style="display: none;">
                                <p class="mb-2"><strong>Nova Logo (Preview):</strong></p>
                                <img id="logoPreviewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">
                                URL do Site (opcional)
                            </label>
                            <input type="url" 
                                   class="form-control @error('url') is-invalid @enderror" 
                                   id="url" 
                                   name="url" 
                                   value="{{ old('url', $partner->url) }}"
                                   placeholder="https://www.exemplo.com.br">
                            <small class="text-muted">Link para o site do parceiro</small>
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="active" 
                                       name="active" 
                                       {{ old('active', $partner->active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="active">
                                    Parceiro Ativo (exibir no site)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Atualizar Parceiro
                            </button>
                            <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-info-circle"></i> Dicas
                    </h6>
                </div>
                <div class="card-body">
                    <h6>Logo do Parceiro</h6>
                    <ul class="small">
                        <li>Use imagens com fundo transparente (PNG)</li>
                        <li>Tamanho recomendado: 300x300px</li>
                        <li>Formato quadrado ou horizontal</li>
                        <li>Boa qualidade e resolução</li>
                    </ul>

                    <h6 class="mt-3">URL do Site</h6>
                    <ul class="small">
                        <li>Link completo com https://</li>
                        <li>Abre em nova aba ao clicar</li>
                        <li>Opcional, mas recomendado</li>
                    </ul>

                    <h6 class="mt-3">Status</h6>
                    <ul class="small">
                        <li><strong>Ativo:</strong> Exibido no site</li>
                        <li><strong>Inativo:</strong> Oculto do site</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow mb-4 border-danger">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-exclamation-triangle"></i> Zona de Perigo
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2">Deletar este parceiro irá remover permanentemente:</p>
                    <ul class="small">
                        <li>Todas as informações</li>
                        <li>Logo do parceiro</li>
                    </ul>
                    <form action="{{ route('admin.partners.destroy', $partner) }}" 
                          method="POST"
                          onsubmit="return confirm('Tem certeza que deseja deletar este parceiro? Esta ação não pode ser desfeita!');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-trash"></i> Deletar Parceiro
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('logoPreviewImg').src = e.target.result;
            document.getElementById('logoPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection

