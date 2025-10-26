@extends('layouts.site')

@section('title', 'Curiosidades - Shâmia Mendes')

@section('content')

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #12395D 0%, #000 100%); margin-top: 70px;">
    <div class="container text-white text-center py-5">
        <h1 class="display-4 fw-bold mb-3">Curiosidades</h1>
        <p class="lead">Conteúdo para te ajudar a decidir sobre seu investimento imobiliário</p>
    </div>
</section>

<!-- Curiosidades Grid -->
<section class="py-5">
    <div class="container">
        @if($curiosities->count() > 0)
        <div class="row g-4">
            @foreach($curiosities as $curiosity)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm hover-shadow border-0">
                    @if($curiosity->image)
                        <img src="{{ Storage::url($curiosity->image) }}" 
                             class="card-img-top" 
                             alt="{{ $curiosity->title }}" 
                             style="height: 250px; object-fit: cover;">
                    @else
                        <div class="bg-gradient" style="height: 250px; background: linear-gradient(135deg, #12395D 0%, #1a5080 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-lightbulb text-white" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        @if($curiosity->country_tag)
                            <div class="mb-2">
                                <span class="badge bg-info">
                                    <i class="bi bi-geo-alt"></i> {{ $curiosity->country_tag }}
                                </span>
                            </div>
                        @endif
                        
                        <h5 class="card-title fw-bold">{{ $curiosity->title }}</h5>
                        <p class="card-text text-muted flex-grow-1">
                            {{ Str::limit(strip_tags($curiosity->content), 150) }}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">
                                <i class="bi bi-calendar3"></i> {{ $curiosity->created_at->format('d/m/Y') }}
                            </small>
                            <a href="{{ route('curiosities.show', $curiosity->id) }}" class="btn btn-sm btn-primary">
                                Ler mais <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Paginação -->
        @if($curiosities->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $curiosities->links() }}
            </div>
        @endif
        
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 5rem; color: #ccc;"></i>
            <p class="text-muted mt-3 fs-5">Nenhuma curiosidade cadastrada no momento.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                <i class="bi bi-house"></i> Voltar para Home
            </a>
        </div>
        @endif
    </div>
</section>

@endsection

@push('styles')
<style>
    .hover-shadow {
        transition: all 0.3s ease;
    }
    
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
    
    .card-img-top {
        transition: transform 0.3s ease;
    }
    
    .card:hover .card-img-top {
        transform: scale(1.05);
    }
    
    .card {
        overflow: hidden;
    }
</style>
@endpush

