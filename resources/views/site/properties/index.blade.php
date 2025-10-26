@extends('layouts.site')

@section('title', 'Todos os Imóveis')

@section('content')
<div style="padding-top: 100px;"></div>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4 mb-2">Todos os Imóveis</h1>
            <p class="text-muted">{{ $properties->total() }} imóveis disponíveis</p>
        </div>
    </div>

    <!-- Filtro por País -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <h5 class="mb-3">Filtrar por País</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('properties.index') }}" class="btn {{ !request('country') ? 'btn-primary' : 'btn-outline-primary' }}">
                            Todos os Países
                        </a>
                        @foreach($countries as $country)
                            <a href="{{ route('site.properties.by-country', $country->slug) }}" class="btn btn-outline-primary">
                                {{ $country->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Listagem de Imóveis -->
    @if($properties->count() > 0)
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm property-card">
                        <!-- Imagem -->
                        <div class="position-relative">
                            @if($property->images->count() > 0)
                                <img src="{{ Storage::url($property->images->first()->path) }}" 
                                     class="card-img-top" 
                                     alt="{{ $property->title }}"
                                     style="height: 250px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x250?text=Sem+Imagem" 
                                     class="card-img-top" 
                                     alt="Sem imagem"
                                     style="height: 250px; object-fit: cover;">
                            @endif

                            <!-- Badges -->
                            <div class="position-absolute top-0 start-0 m-2">
                                @if($property->highlight)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill"></i> Destaque
                                    </span>
                                @endif
                                @if($property->status == 'sold')
                                    <span class="badge bg-danger">Vendido</span>
                                @elseif($property->status == 'reserved')
                                    <span class="badge bg-info">Reservado</span>
                                @else
                                    <span class="badge bg-success">Disponível</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title">{{ $property->title }}</h5>
                            
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt"></i> {{ $property->city->name }}, {{ $property->country->name }}
                            </p>

                            <h4 class="text-primary mb-3">
                                {{ $property->currency }} {{ number_format($property->price, 2, ',', '.') }}
                            </h4>

                            <div class="d-flex justify-content-between text-muted small mb-3">
                                @if($property->area_m2)
                                    <span><i class="bi bi-rulers"></i> {{ number_format($property->area_m2, 0) }} m²</span>
                                @endif
                                @if($property->bedrooms)
                                    <span><i class="bi bi-door-closed"></i> {{ $property->bedrooms }} quartos</span>
                                @endif
                                @if($property->bathrooms)
                                    <span><i class="bi bi-droplet"></i> {{ $property->bathrooms }} banheiros</span>
                                @endif
                            </div>

                            <a href="{{ route('site.properties.show', $property->slug) }}" class="btn btn-outline-primary w-100">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="mt-5">
            {{ $properties->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Nenhum imóvel disponível no momento.
        </div>
    @endif
</div>

<style>
.property-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>
@endsection

