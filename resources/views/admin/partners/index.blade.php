@extends('layouts.admin')

@section('title', 'Gerenciar Parceiros')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-people-fill"></i> Parceiros
        </h1>
        <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Adicionar Parceiro
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Lista de Parceiros ({{ $partners->total() }})
            </h6>
        </div>
        <div class="card-body">
            @if($partners->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="80">Logo</th>
                                <th>Nome</th>
                                <th>URL</th>
                                <th width="100" class="text-center">Status</th>
                                <th width="200" class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($partners as $partner)
                                <tr>
                                    <td>
                                        <img src="{{ $partner->logo_url }}" 
                                             alt="{{ $partner->name }}" 
                                             class="img-thumbnail"
                                             style="max-width: 60px; max-height: 60px; object-fit: contain;">
                                    </td>
                                    <td>
                                        <strong>{{ $partner->name }}</strong>
                                    </td>
                                    <td>
                                        @if($partner->url)
                                            <a href="{{ $partner->url }}" target="_blank" class="text-decoration-none">
                                                <i class="bi bi-link-45deg"></i> {{ Str::limit($partner->url, 40) }}
                                            </a>
                                        @else
                                            <span class="text-muted">Sem link</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.partners.toggleActive', $partner) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $partner->active ? 'btn-success' : 'btn-secondary' }}">
                                                @if($partner->active)
                                                    <i class="bi bi-check-circle"></i> Ativo
                                                @else
                                                    <i class="bi bi-x-circle"></i> Inativo
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.partners.edit', $partner) }}" 
                                           class="btn btn-sm btn-warning" 
                                           title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.partners.destroy', $partner) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Tem certeza que deseja deletar este parceiro?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Deletar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $partners->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-people" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Nenhum parceiro cadastrado ainda.</p>
                    <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Adicionar Primeiro Parceiro
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

