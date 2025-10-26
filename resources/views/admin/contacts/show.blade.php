@extends('layouts.admin')

@section('title', 'Mensagem de Contato')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Mensagem de Contato</h1>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-envelope"></i> Detalhes da Mensagem
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Informações do Remetente -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="text-muted small">Nome</label>
                            <p class="fw-bold">{{ $contact->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">E-mail</label>
                            <p class="fw-bold">
                                <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="text-muted small">Telefone/WhatsApp</label>
                            <p class="fw-bold">
                                @if($contact->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}" target="_blank">
                                    <i class="bi bi-whatsapp text-success"></i> {{ $contact->phone }}
                                </a>
                                @else
                                <span class="text-muted">Não informado</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Data de Envio</label>
                            <p class="fw-bold">{{ $contact->created_at->format('d/m/Y \à\s H:i') }}</p>
                        </div>
                    </div>

                    <hr>

                    <!-- Mensagem -->
                    <div class="mb-4">
                        <label class="text-muted small">Mensagem</label>
                        <div class="bg-light p-3 rounded border">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $contact->message }}</p>
                        </div>
                    </div>

                    <!-- Notas/Observações -->
                    <div class="mb-4" id="notes-section">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="text-muted small mb-0">
                                <i class="bi bi-pencil-square"></i> Notas/Observações Internas
                            </label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="edit-notes-btn" onclick="enableNotesEdit()">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                        </div>
                        
                        <form action="{{ route('admin.contacts.updateNotes', $contact->id) }}" method="POST" id="notes-form">
                            @csrf
                            <textarea name="notes" 
                                      id="notes-textarea"
                                      class="form-control mb-2" 
                                      rows="4" 
                                      readonly
                                      placeholder="Nenhuma nota adicionada ainda...">{{ old('notes', $contact->notes) }}</textarea>
                            
                            <div id="notes-actions" style="display: none;">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-save"></i> Salvar Nota
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="cancelNotesEdit()">
                                    <i class="bi bi-x"></i> Cancelar
                                </button>
                            </div>
                        </form>
                    </div>

                    <script>
                    let originalNotes = '';

                    function enableNotesEdit() {
                        const textarea = document.getElementById('notes-textarea');
                        const editBtn = document.getElementById('edit-notes-btn');
                        const actions = document.getElementById('notes-actions');
                        
                        // Salvar valor original
                        originalNotes = textarea.value;
                        
                        // Habilitar edição
                        textarea.removeAttribute('readonly');
                        textarea.focus();
                        
                        // Mostrar botões de ação
                        editBtn.style.display = 'none';
                        actions.style.display = 'block';
                    }

                    function cancelNotesEdit() {
                        const textarea = document.getElementById('notes-textarea');
                        const editBtn = document.getElementById('edit-notes-btn');
                        const actions = document.getElementById('notes-actions');
                        
                        // Restaurar valor original
                        textarea.value = originalNotes;
                        
                        // Desabilitar edição
                        textarea.setAttribute('readonly', true);
                        
                        // Esconder botões de ação
                        editBtn.style.display = 'block';
                        actions.style.display = 'none';
                    }
                    </script>

                    <hr>

                    <!-- Ações -->
                    <div class="d-flex gap-2">
                        @if($contact->read)
                        <form action="{{ route('admin.contacts.markAsUnread', $contact->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="bi bi-envelope"></i> Marcar como não lida
                            </button>
                        </form>
                        @else
                        <form action="{{ route('admin.contacts.markAsRead', $contact->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-envelope-open"></i> Marcar como lida
                            </button>
                        </form>
                        @endif

                        <button type="button" 
                                class="btn btn-danger ms-auto" 
                                onclick="if(confirm('Deseja excluir esta mensagem?')) document.getElementById('delete-form').submit()">
                            <i class="bi bi-trash"></i> Excluir
                        </button>
                    </div>

                    <form id="delete-form" 
                          action="{{ route('admin.contacts.destroy', $contact->id) }}" 
                          method="POST" 
                          class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Status -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Status</h6>
                </div>
                <div class="card-body">
                    @if($contact->read)
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle"></i> Lida
                        <br>
                        <small class="text-muted">
                            {{ $contact->read_at->format('d/m/Y \à\s H:i') }}
                        </small>
                    </div>
                    @else
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-circle"></i> Não lida
                    </div>
                    @endif
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">Ações Rápidas</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-list"></i> Ver Todas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

