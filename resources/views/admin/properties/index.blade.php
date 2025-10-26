@extends('layouts.admin')

@section('title', 'Imóveis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Imóveis</h1>
    <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Novo Imóvel
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($properties->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Título</th>
                        <th>País</th>
                        <th>Cidade</th>
                        <th>Preço</th>
                        <th>Status</th>
                        <th>Destaque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($properties as $property)
                    <tr>
                        <td>
                            @if($property->images->count() > 0)
                                <img src="{{ Storage::url($property->images->first()->path) }}" alt="{{ $property->title }}" class="image-preview">
                            @else
                                <div class="bg-secondary image-preview"></div>
                            @endif
                        </td>
                        <td>{{ $property->title }}</td>
                        <td>{{ $property->country->name }}</td>
                        <td>{{ $property->city->name }}</td>
                        <td>{{ $property->currency }} {{ number_format($property->price, 2, ',', '.') }}</td>
                        <td>
                            @if($property->status === 'available')
                                <span class="badge bg-success">Disponível</span>
                            @elseif($property->status === 'sold')
                                <span class="badge bg-danger">Vendido</span>
                            @else
                                <span class="badge bg-warning">Reservado</span>
                            @endif
                        </td>
                        <td>
                            @if($property->highlight)
                                <i class="bi bi-star-fill text-warning"></i>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="btn btn-sm btn-info" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.properties.edit', $property) }}" class="btn btn-sm btn-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este imóvel?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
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
            {{ $properties->links() }}
        </div>
        @else
        <p class="text-muted mb-0">Nenhum imóvel cadastrado.</p>
        @endif
    </div>
</div>
@endsection

