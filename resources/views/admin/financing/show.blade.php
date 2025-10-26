@extends('layouts.admin')

@section('title', 'Detalhes da Solicitação de Financiamento')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0">Detalhes da Solicitação #{{ $financingRequest->id }}</h1>
        <a href="{{ route('admin.financing.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Informações do Cliente -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white border-0">
                    <h6 class="mb-0"><i class="bi bi-person-fill"></i> Informações do Cliente</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Nome:</strong><br>
                        <span>{{ $financingRequest->name }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>E-mail:</strong><br>
                        <a href="mailto:{{ $financingRequest->email }}" class="text-primary">
                            <i class="bi bi-envelope-fill"></i> {{ $financingRequest->email }}
                        </a>
                    </div>
                    <div class="mb-3">
                        <strong>Telefone:</strong><br>
                        <span>{{ $financingRequest->phone ?? '-' }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>WhatsApp:</strong><br>
                        @if($financingRequest->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $financingRequest->phone) }}" 
                               target="_blank" 
                               class="text-success">
                                <i class="bi bi-whatsapp"></i> {{ $financingRequest->phone }}
                            </a>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                    <div class="mb-3">
                        <strong>Cidade/Estado (EUA):</strong><br>
                        <span>{{ $financingRequest->city_state_us ?? '-' }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Cidadania:</strong><br>
                        <span>{{ $financingRequest->citizenship ?? '-' }}</span>
                    </div>
                    <div class="mb-0">
                        <strong>Data da Solicitação:</strong><br>
                        <span>{{ $financingRequest->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações Financeiras -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white border-0">
                    <h6 class="mb-0"><i class="bi bi-cash-stack"></i> Informações Financeiras</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Valor do Imóvel:</strong><br>
                        @if($financingRequest->desired_price_usd)
                            <span class="text-success fw-bold fs-5">USD {{ number_format($financingRequest->desired_price_usd, 2, ',', '.') }}</span>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                    <div class="mb-3">
                        <strong>Entrada:</strong><br>
                        @if($financingRequest->down_payment_usd)
                            <span>USD {{ number_format($financingRequest->down_payment_usd, 2, ',', '.') }}</span>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                    <div class="mb-3">
                        <strong>Renda Anual:</strong><br>
                        @if($financingRequest->income_usd)
                            <span>USD {{ number_format($financingRequest->income_usd, 2, ',', '.') }}</span>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                    <div class="mb-0">
                        <strong>LTV Estimado:</strong><br>
                        @if($financingRequest->desired_price_usd && $financingRequest->down_payment_usd)
                            @php
                                $ltv = (($financingRequest->desired_price_usd - $financingRequest->down_payment_usd) / $financingRequest->desired_price_usd) * 100;
                            @endphp
                            <span class="badge bg-info fs-6">{{ number_format($ltv, 1) }}%</span>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Mensagem do Cliente -->
        @if($financingRequest->message)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="mb-0"><i class="bi bi-chat-left-text-fill"></i> Mensagem do Cliente</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $financingRequest->message }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Status e Observações -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark border-0">
                    <h6 class="mb-0"><i class="bi bi-clipboard-check-fill"></i> Status e Observações</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.financing.updateStatus', $financingRequest->id) }}" method="POST" id="statusForm">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status Atual:</label>
                                <div class="mb-2">
                                    @if($financingRequest->status === 'pending')
                                        <span class="badge bg-warning text-dark fs-6">
                                            <i class="bi bi-clock-fill"></i> Pendente
                                        </span>
                                    @else
                                        <span class="badge bg-success fs-6">
                                            <i class="bi bi-check-circle-fill"></i> Respondido
                                        </span>
                                    @endif
                                </div>
                                
                                @if($financingRequest->responded_at)
                                    <small class="text-muted">
                                        Respondido em: {{ $financingRequest->responded_at->format('d/m/Y H:i') }}
                                    </small>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold">Alterar Status:</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="pending" {{ $financingRequest->status === 'pending' ? 'selected' : '' }}>
                                        Pendente
                                    </option>
                                    <option value="responded" {{ $financingRequest->status === 'responded' ? 'selected' : '' }}>
                                        Respondido
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="notes" class="form-label fw-bold mb-0">Observações Internas:</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="editNotesBtn">
                                    <i class="bi bi-pencil-fill"></i> Editar
                                </button>
                            </div>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control" 
                                      rows="4" 
                                      readonly
                                      placeholder="Clique em 'Editar' para adicionar observações...">{{ old('notes', $financingRequest->notes) }}</textarea>
                            <small class="form-text text-muted">
                                <i class="bi bi-info-circle"></i> Estas observações são apenas para uso interno e não serão enviadas ao cliente.
                            </small>
                        </div>

                        <div class="alert alert-light border">
                            <i class="bi bi-lightbulb-fill text-warning"></i> 
                            <strong>Dica:</strong> Para responder ao cliente, copie o e-mail 
                            <code>{{ $financingRequest->email }}</code> e responda diretamente pelo seu e-mail pessoal.
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveBtn" style="display: none;">
                            <i class="bi bi-save-fill"></i> Salvar Alterações
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtn = document.getElementById('editNotesBtn');
    const saveBtn = document.getElementById('saveBtn');
    const notesField = document.getElementById('notes');
    const statusSelect = document.getElementById('status');
    
    // Botão Editar
    editBtn.addEventListener('click', function() {
        notesField.removeAttribute('readonly');
        notesField.focus();
        notesField.classList.add('border-primary');
        editBtn.style.display = 'none';
        saveBtn.style.display = 'inline-block';
    });
    
    // Mostrar botão salvar se alterar o status
    statusSelect.addEventListener('change', function() {
        saveBtn.style.display = 'inline-block';
    });
    
    // Após salvar, voltar ao estado readonly
    const form = document.getElementById('statusForm');
    form.addEventListener('submit', function() {
        notesField.setAttribute('readonly', 'readonly');
        notesField.classList.remove('border-primary');
    });
});
</script>
@endsection

