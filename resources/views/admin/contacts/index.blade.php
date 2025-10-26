@extends('layouts.admin')

@section('title', 'Mensagens de Contato')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Mensagens de Contato</h1>
        @if($unreadCount > 0)
        <span class="badge bg-danger fs-6">{{ $unreadCount }} não lida(s)</span>
        @endif
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">Status</th>
                            <th width="20%">Nome</th>
                            <th width="20%">E-mail</th>
                            <th width="15%">Telefone</th>
                            <th width="25%">Mensagem</th>
                            <th width="10%">Data</th>
                            <th width="5%">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr class="{{ !$contact->read ? 'table-primary' : '' }}">
                            <td class="text-center">
                                @if($contact->read)
                                <i class="bi bi-envelope-open text-muted" title="Lida"></i>
                                @else
                                <i class="bi bi-envelope-fill text-primary" title="Não lida"></i>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $contact->name }}</strong>
                                @if(!$contact->read)
                                <span class="badge bg-danger ms-1">Novo</span>
                                @endif
                            </td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone ?? '-' }}</td>
                            <td>
                                <div class="text-truncate" style="max-width: 300px;">
                                    {{ $contact->message }}
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $contact->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.contacts.show', $contact->id) }}" 
                                       class="btn btn-outline-primary" 
                                       title="Visualizar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-danger" 
                                            onclick="if(confirm('Deseja excluir esta mensagem?')) document.getElementById('delete-form-{{ $contact->id }}').submit()"
                                            title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $contact->id }}" 
                                      action="{{ route('admin.contacts.destroy', $contact->id) }}" 
                                      method="POST" 
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $contacts->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="text-muted mt-3">Nenhuma mensagem recebida ainda</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Legenda -->
    <div class="mt-3">
        <small class="text-muted">
            <i class="bi bi-envelope-fill text-primary"></i> Não lida &nbsp;&nbsp;
            <i class="bi bi-envelope-open text-muted"></i> Lida
        </small>
    </div>
</div>
@endsection

