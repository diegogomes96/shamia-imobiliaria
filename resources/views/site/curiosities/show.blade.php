@extends('layouts.site')

@section('title', $curiosity->title . ' - Curiosidades')

@section('content')

<!-- Hero com Imagem -->
<section class="position-relative" style="margin-top: 70px;">
    @if($curiosity->image)
        <div class="position-relative" style="height: 400px; overflow: hidden;">
            <img src="{{ Storage::url($curiosity->image) }}" 
                 class="w-100 h-100" 
                 alt="{{ $curiosity->title }}" 
                 style="object-fit: cover; filter: brightness(0.7);">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" 
                 style="background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));">
                <div class="container text-white">
                    @if($curiosity->country_tag)
                        <div class="mb-3">
                            <span class="badge bg-info fs-6 px-3 py-2">
                                <i class="bi bi-geo-alt"></i> {{ $curiosity->country_tag }}
                            </span>
                        </div>
                    @endif
                    <h1 class="display-4 fw-bold mb-3">{{ $curiosity->title }}</h1>
                    <p class="lead">
                        <i class="bi bi-calendar3"></i> Publicado em {{ $curiosity->created_at->format('d/m/Y') }}
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="py-5" style="background: linear-gradient(135deg, #12395D 0%, #000 100%);">
            <div class="container text-white text-center py-5">
                @if($curiosity->country_tag)
                    <div class="mb-3">
                        <span class="badge bg-info fs-6 px-3 py-2">
                            <i class="bi bi-geo-alt"></i> {{ $curiosity->country_tag }}
                        </span>
                    </div>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $curiosity->title }}</h1>
                <p class="lead">
                    <i class="bi bi-calendar3"></i> Publicado em {{ $curiosity->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    @endif
</section>

<!-- Conteúdo -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article class="content-article">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="article-content fs-5 lh-lg">
                                {!! nl2br(e($curiosity->content)) !!}
                            </div>
                            
                            <hr class="my-5">
                            
                            <!-- Compartilhar -->
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <h6 class="text-muted mb-2">Compartilhar:</h6>
                                    <div class="d-flex gap-2">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('curiosities.show', $curiosity->id)) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-facebook"></i> Facebook
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('curiosities.show', $curiosity->id)) }}&text={{ urlencode($curiosity->title) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-twitter"></i> Twitter
                                        </a>
                                        <a href="https://wa.me/?text={{ urlencode($curiosity->title . ' - ' . route('curiosities.show', $curiosity->id)) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-whatsapp"></i> WhatsApp
                                        </a>
                                    </div>
                                </div>
                                
                                <a href="{{ route('curiosities.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Voltar
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- Outras Curiosidades -->
@if($relatedCuriosities->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-4 fw-bold">Outras Curiosidades</h3>
        <div class="row g-4">
            @foreach($relatedCuriosities as $related)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-shadow border-0">
                    @if($related->image)
                        <img src="{{ Storage::url($related->image) }}" 
                             class="card-img-top" 
                             alt="{{ $related->title }}" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-gradient" style="height: 200px; background: linear-gradient(135deg, #12395D 0%, #1a5080 100%);"></div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $related->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($related->content), 100) }}</p>
                        <a href="{{ route('curiosities.show', $related->id) }}" class="btn btn-sm btn-primary">
                            Ler mais <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<style>
    .article-content {
        color: #333;
        line-height: 1.8;
    }
    
    .article-content p {
        margin-bottom: 1.5rem;
    }
    
    .hover-shadow {
        transition: all 0.3s ease;
    }
    
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
</style>
@endpush

