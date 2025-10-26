@extends('layouts.admin')

@section('title', 'Novo País')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Cadastrar Novo País</h5>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.countries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome do País <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Exemplo: Brasil, Portugal, Estados Unidos
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Imagem do Card</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Imagem que aparecerá no card do país na página inicial. Formatos: JPG, PNG, WEBP. Tamanho máximo: 2MB
                        </small>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        Após cadastrar o país, você poderá adicionar cidades na página de edição.
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Cadastrar País
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

