@extends('layouts.admin')

@section('title', 'Vídeos das Redes Sociais')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Vídeos das Redes Sociais</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal" onclick="openCreateModal()">
        <i class="bi bi-plus-circle"></i> Novo Vídeo
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($videos->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 80px;">Plataforma</th>
                        <th>Título</th>
                        <th style="width: 400px;">URL</th>
                        <th style="width: 100px;" class="text-center">Status</th>
                        <th style="width: 150px;" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($videos as $video)
                    <tr>
                        <td>
                            @if($video->platform === 'instagram')
                                <span class="badge bg-danger">
                                    <i class="bi bi-instagram"></i> Instagram
                                </span>
                            @elseif($video->platform === 'tiktok')
                                <span class="badge bg-dark">
                                    <i class="bi bi-tiktok"></i> TikTok
                                </span>
                            @elseif($video->platform === 'youtube')
                                <span class="badge bg-danger">
                                    <i class="bi bi-youtube"></i> YouTube
                                </span>
                            @endif
                        </td>
                        <td>{{ $video->title }}</td>
                        <td>
                            <a href="{{ $video->url }}" target="_blank" class="text-decoration-none">
                                {{ Str::limit($video->url, 50) }}
                                <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            @if($video->active)
                                <span class="badge bg-success">Ativo</span>
                            @else
                                <span class="badge bg-secondary">Inativo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" onclick="openEditModal({{ $video->id }}, '{{ $video->platform }}', '{{ addslashes($video->title) }}', '{{ $video->url }}', {{ $video->active ? 'true' : 'false' }})" data-bs-toggle="modal" data-bs-target="#videoModal" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este vídeo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $videos->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-film" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">Nenhum vídeo cadastrado ainda.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal" onclick="openCreateModal()">
                <i class="bi bi-plus-circle"></i> Cadastrar Primeiro Vídeo
            </button>
        </div>
        @endif
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <i class="bi bi-info-circle"></i> Como Copiar Links dos Vídeos
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <h6><i class="bi bi-instagram text-danger"></i> Instagram</h6>
                <ol class="small">
                    <li>Abra o vídeo/reel no Instagram</li>
                    <li>Clique em "..." (três pontos)</li>
                    <li>Selecione "Copiar link"</li>
                    <li>Cole no campo URL</li>
                </ol>
            </div>
            <div class="col-md-4">
                <h6><i class="bi bi-tiktok text-dark"></i> TikTok</h6>
                <ol class="small">
                    <li>Abra o vídeo no TikTok</li>
                    <li>Clique em "Compartilhar"</li>
                    <li>Selecione "Copiar link"</li>
                    <li>Cole no campo URL</li>
                </ol>
            </div>
            <div class="col-md-4">
                <h6><i class="bi bi-youtube text-danger"></i> YouTube</h6>
                <ol class="small">
                    <li>Abra o vídeo no YouTube</li>
                    <li>Clique em "Compartilhar"</li>
                    <li>Copie o link</li>
                    <li>Cole no campo URL</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Cadastro/Edição -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="videoForm" method="POST" action="{{ route('admin.videos.store') }}">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="video_id" id="videoId">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModalLabel">Novo Vídeo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="platform" class="form-label">Plataforma <span class="text-danger">*</span></label>
                                <select class="form-select @error('platform') is-invalid @enderror" id="platform" name="platform" required>
                                    <option value="">Selecione a plataforma</option>
                                    <option value="instagram">📷 Instagram</option>
                                    <option value="tiktok">🎵 TikTok</option>
                                    <option value="youtube">📺 YouTube</option>
                                </select>
                                @error('platform')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       placeholder="Ex: Tour Virtual - Apartamento em Miami"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Use um título descritivo e atraente
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="url" class="form-label">URL do Vídeo <span class="text-danger">*</span></label>
                                <input type="url" 
                                       class="form-control @error('url') is-invalid @enderror" 
                                       id="url" 
                                       name="url" 
                                       placeholder="https://..."
                                       required>
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Cole o link completo do vídeo
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="active" 
                                           name="active" 
                                           value="1"
                                           checked>
                                    <label class="form-check-label" for="active">
                                        Vídeo ativo (será exibido no site)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">💡 Dicas</h6>
                                    <ul class="small mb-0">
                                        <li class="mb-2">Use títulos descritivos</li>
                                        <li class="mb-2">Recomendado: 4-8 vídeos</li>
                                        <li class="mb-2">Atualize regularmente</li>
                                        <li>Teste o link antes de salvar</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> <span id="submitButtonText">Salvar Vídeo</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    // Reset form
    document.getElementById('videoForm').reset();
    document.getElementById('videoForm').action = '{{ route("admin.videos.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('videoId').value = '';
    
    // Update modal title and button
    document.getElementById('videoModalLabel').textContent = 'Novo Vídeo';
    document.getElementById('submitButtonText').textContent = 'Salvar Vídeo';
    
    // Set active checkbox as checked by default
    document.getElementById('active').checked = true;
}

function openEditModal(id, platform, title, url, active) {
    // Set form action for update
    document.getElementById('videoForm').action = '/admin/videos/' + id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('videoId').value = id;
    
    // Fill form fields
    document.getElementById('platform').value = platform;
    document.getElementById('title').value = title;
    document.getElementById('url').value = url;
    document.getElementById('active').checked = active;
    
    // Update modal title and button
    document.getElementById('videoModalLabel').textContent = 'Editar Vídeo';
    document.getElementById('submitButtonText').textContent = 'Atualizar Vídeo';
}

// Reopen modal if there are validation errors
@if($errors->any())
    var videoModal = new bootstrap.Modal(document.getElementById('videoModal'));
    videoModal.show();
    
    // If editing, restore the form data
    @if(old('video_id'))
        document.getElementById('videoForm').action = '/admin/videos/{{ old("video_id") }}';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('videoId').value = '{{ old("video_id") }}';
        document.getElementById('videoModalLabel').textContent = 'Editar Vídeo';
        document.getElementById('submitButtonText').textContent = 'Atualizar Vídeo';
    @endif
    
    // Restore form values
    document.getElementById('platform').value = '{{ old("platform") }}';
    document.getElementById('title').value = '{{ old("title") }}';
    document.getElementById('url').value = '{{ old("url") }}';
    document.getElementById('active').checked = {{ old('active') ? 'true' : 'false' }};
@endif
</script>
@endsection

