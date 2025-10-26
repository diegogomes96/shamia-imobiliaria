@extends('layouts.admin')

@section('title', 'Editar País')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Editar País</h5>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.countries.update', $country) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome do País <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $country->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Imagem do Card</label>
                        @if($country->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($country->image) }}" alt="{{ $country->name }}" 
                                     class="img-thumbnail" style="max-height: 150px;">
                                <p class="text-muted small mt-1">Imagem atual</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Deixe em branco para manter a imagem atual. Formatos: JPG, PNG, WEBP. Tamanho máximo: 2MB
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> Excluir País
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Atualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Cidades de {{ $country->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.countries.cities.store', $country) }}" method="POST" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" placeholder="Nome da cidade" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Adicionar
                        </button>
                    </div>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </form>

                @if($cities->count() > 0)
                    <div class="list-group">
                        @foreach($cities as $city)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $city->name }}</span>
                                <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta cidade?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Nenhuma cidade cadastrada ainda.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir o país <strong>{{ $country->name }}</strong>?</p>
                @if($country->properties()->count() > 0)
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Este país possui {{ $country->properties()->count() }} imóvel(is) cadastrado(s) e não pode ser excluído.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                @if($country->properties()->count() == 0)
                    <form action="{{ route('admin.countries.destroy', $country) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Confirmar Exclusão</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

