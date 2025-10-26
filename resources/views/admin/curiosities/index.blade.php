@extends('layouts.admin')

@section('title', 'Curiosidades')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Curiosidades</h1>
    <a href="{{ route('admin.curiosities.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nova Curiosidade
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Título</th>
                        <th>Tag País</th>
                        <th width="120">Imagem</th>
                        <th width="100">Status</th>
                        <th width="150">Data</th>
                        <th width="200">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($curiosities as $curiosity)
                        <tr>
                            <td>{{ $curiosity->id }}</td>
                            <td>{{ Str::limit($curiosity->title, 50) }}</td>
                            <td>
                                @if($curiosity->country_tag)
                                    <span class="badge bg-info">{{ $curiosity->country_tag }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($curiosity->image)
                                    <img src="{{ asset('storage/' . $curiosity->image) }}" 
                                         alt="{{ $curiosity->title }}" 
                                         class="img-thumbnail" 
                                         style="max-height: 50px; max-width: 80px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Sem imagem</span>
                                @endif
                            </td>
                            <td>
                                @if($curiosity->active)
                                    <span class="badge bg-success">Ativo</span>
                                @else
                                    <span class="badge bg-secondary">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $curiosity->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <a href="{{ route('admin.curiosities.edit', $curiosity) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <form action="{{ route('admin.curiosities.destroy', $curiosity) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta curiosidade?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">Nenhuma curiosidade cadastrada no momento.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($curiosities->hasPages())
            <div class="mt-3">
                {{ $curiosities->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

