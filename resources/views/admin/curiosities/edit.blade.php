@extends('layouts.admin')

@section('title', 'Editar Curiosidade')

@section('content')
<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Editar Curiosidade</h5>
                <a href="{{ route('admin.curiosities.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.curiosities.update', $curiosity) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $curiosity->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Título principal da curiosidade
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Conteúdo <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" name="content" rows="8" required>{{ old('content', $curiosity->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Descrição completa da curiosidade
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="country_tag" class="form-label">Tag de País</label>
                                <input type="text" class="form-control @error('country_tag') is-invalid @enderror" 
                                       id="country_tag" name="country_tag" value="{{ old('country_tag', $curiosity->country_tag) }}" 
                                       placeholder="Ex: Portugal, EUA, Brasil">
                                @error('country_tag')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Opcional. País relacionado à curiosidade
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Imagem</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Opcional. Tamanho máximo: 2MB. Deixe em branco para manter a imagem atual.
                                </small>
                            </div>
                        </div>
                    </div>

                    @if($curiosity->image)
                        <div class="mb-3">
                            <label class="form-label">Imagem Atual</label>
                            <div>
                                <img src="{{ asset('storage/' . $curiosity->image) }}" 
                                     alt="{{ $curiosity->title }}" 
                                     class="img-thumbnail" 
                                     style="max-height: 200px; max-width: 300px; object-fit: cover;">
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label d-block">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="active" name="active" 
                                   {{ old('active', $curiosity->active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">
                                Ativo (visível no site)
                            </label>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.curiosities.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Atualizar Curiosidade
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

