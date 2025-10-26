@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Imóveis</h6>
                        <h2 class="mb-0">{{ $stats['properties'] }}</h2>
                    </div>
                    <i class="bi bi-house-door display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Destaques</h6>
                        <h2 class="mb-0">{{ $stats['highlighted_properties'] }}</h2>
                    </div>
                    <i class="bi bi-star-fill display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Financiamentos</h6>
                        <h2 class="mb-0">{{ $stats['financing_requests'] }}</h2>
                    </div>
                    <i class="bi bi-cash-stack display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Parceiros</h6>
                        <h2 class="mb-0">{{ $stats['partners'] }}</h2>
                    </div>
                    <i class="bi bi-people-fill display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Financing Requests -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Solicitações de Financiamento Recentes</h5>
    </div>
    <div class="card-body">
        @if($recent_requests->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Valor Desejado</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_requests as $request)
                    <tr>
                        <td>{{ $request->name }}</td>
                        <td>{{ $request->email }}</td>
                        <td>{{ $request->phone }}</td>
                        <td>USD {{ number_format($request->desired_price_usd ?? 0, 2, ',', '.') }}</td>
                        <td>
                            @if($request->status === 'pending')
                                <span class="badge bg-warning">Pendente</span>
                            @elseif($request->status === 'responded')
                                <span class="badge bg-success">Respondido</span>
                            @else
                                <span class="badge bg-secondary">Arquivado</span>
                            @endif
                        </td>
                        <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.financing.show', $request) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted mb-0">Nenhuma solicitação recente.</p>
        @endif
    </div>
</div>

<!-- Quick Links -->
<div class="row g-4 mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-plus-circle display-1 text-primary mb-3"></i>
                <h5>Novo Imóvel</h5>
                <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">Cadastrar</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-gear display-1 text-secondary mb-3"></i>
                <h5>Configurações</h5>
                <a href="{{ route('admin.settings') }}" class="btn btn-secondary">Acessar</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-globe display-1 text-success mb-3"></i>
                <h5>Ver Site</h5>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-success">Abrir</a>
            </div>
        </div>
    </div>
</div>
@endsection

