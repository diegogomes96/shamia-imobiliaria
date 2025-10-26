@extends('layouts.site')

@section('title', $property->title . ' - Shâmia Mendes')

@section('content')
<div style="padding-top: 80px;"></div>

<section class="py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Início</a></li>
                <li class="breadcrumb-item"><a href="{{ route('site.properties.by-country', $property->country->slug) }}">{{ $property->country->name }}</a></li>
                <li class="breadcrumb-item active">{{ $property->title }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Images Gallery -->
            <div class="col-lg-8">
                @if($property->images->count() > 0)
                <div id="propertyGallery" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @foreach($property->images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ Storage::url($image->path) }}" class="d-block w-100" alt="{{ $property->title }}" style="height: 500px; object-fit: cover;">
                        </div>
                        @endforeach
                    </div>
                    @if($property->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyGallery" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyGallery" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    @endif
                </div>
                
                <!-- Thumbnails -->
                @if($property->images->count() > 1)
                <div class="row g-2 mb-4">
                    @foreach($property->images->take(6) as $index => $image)
                    <div class="col-2">
                        <img src="{{ Storage::url($image->path) }}" class="img-fluid rounded cursor-pointer" data-bs-target="#propertyGallery" data-bs-slide-to="{{ $index }}" alt="Thumbnail">
                    </div>
                    @endforeach
                </div>
                @endif
                @endif

                <!-- Description -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="card-title">Descrição</h2>
                        <p class="card-text">{{ $property->description ?? 'Sem descrição disponível.' }}</p>
                    </div>
                </div>

                <!-- Map -->
                @if($property->latitude && $property->longitude)
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-3">Localização</h2>
                        <div id="map" style="height: 400px; border-radius: 8px;"></div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Property Info -->
            <div class="col-lg-4">
                <div class="card shadow sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <h1 class="h3 mb-3">{{ $property->title }}</h1>
                        
                        <p class="text-muted mb-3">
                            <i class="bi bi-geo-alt"></i> {{ $property->city->name }}, {{ $property->country->name }}
                        </p>

                        <h2 class="display-5 fw-bold text-primary mb-4">
                            {{ $property->currency }} {{ number_format($property->price, 0, ',', '.') }}
                        </h2>

                        <!-- Features -->
                        <div class="row g-3 mb-4">
                            @if($property->bedrooms)
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-door-closed fs-4 me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Quartos</small>
                                        <strong>{{ $property->bedrooms }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($property->bathrooms)
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-droplet fs-4 me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Banheiros</small>
                                        <strong>{{ $property->bathrooms }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($property->area_m2)
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-rulers fs-4 me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Área</small>
                                        <strong>{{ number_format($property->area_m2, 2, ',', '.') }} m²</strong>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        @if($property->address)
                        <p class="mb-3">
                            <i class="bi bi-map"></i> {{ $property->address }}
                        </p>
                        @endif

                        <!-- Contact Buttons -->
                        @if($settings && $settings->whatsapp)
                        <a href="https://wa.me/{{ $settings->whatsapp }}?text=Olá! Tenho interesse no imóvel: {{ $property->title }}" target="_blank" class="btn btn-success w-100 mb-2">
                            <i class="bi bi-whatsapp"></i> Falar no WhatsApp
                        </a>
                        @endif

                        @if($property->country->slug === 'florida' && $property->financing_link_us)
                        <a href="{{ $property->financing_link_us }}" target="_blank" class="btn btn-primary w-100">
                            Simular Financiamento
                        </a>
                        @elseif($property->country->slug === 'florida')
                        <a href="{{ route('financing.us') }}" class="btn btn-primary w-100">
                            Simular Financiamento
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Properties -->
        @if($relatedProperties->count() > 0)
        <div class="mt-5">
            <h2 class="mb-4">Imóveis Relacionados</h2>
            <div class="row g-4">
                @foreach($relatedProperties as $related)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        @if($related->images->count() > 0)
                            <img src="{{ Storage::url($related->images->first()->path) }}" class="card-img-top" alt="{{ $related->title }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $related->title }}</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt"></i> {{ $related->city->name }}
                            </p>
                            <p class="fs-5 fw-bold text-primary mb-3">
                                {{ $related->currency }} {{ number_format($related->price, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('site.properties.show', $related->slug) }}" class="btn btn-outline-primary w-100">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
@if($property->latitude && $property->longitude)
<script>
    // Initialize map
    const map = L.map('map').setView([{{ $property->latitude }}, {{ $property->longitude }}], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    L.marker([{{ $property->latitude }}, {{ $property->longitude }}]).addTo(map)
        .bindPopup('<b>{{ $property->title }}</b><br>{{ $property->address }}')
        .openPopup();
</script>
@endif
@endpush

