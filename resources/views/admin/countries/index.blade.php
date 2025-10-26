@extends('layouts.admin')
@section('title', 'Países')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Países</h1>
    <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Novo País
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="80">Imagem</th>
                        <th>Nome</th>
                        <th>Cidades</th>
                        <th>Imóveis</th>
                        <th width="200">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($countries as $country)
                        <tr>
                            <td>
                                @if($country->image)
                                    <img src="{{ Storage::url($country->image) }}" alt="{{ $country->name }}" 
                                         class="img-thumbnail" style="max-height: 50px; max-width: 80px; object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $country->name }}</td>
                            <td>{{ $country->cities_count }}</td>
                            <td>{{ $country->properties_count }}</td>
                            <td>
                                <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                @if($country->properties_count == 0)
                                    <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este país?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Nenhum país cadastrado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

