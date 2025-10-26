<!-- Seção de Parceiros -->
<section id="parceiros" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Nossos Parceiros</h2>
            <p class="text-muted">Empresas que confiam em nosso trabalho</p>
        </div>

        @if($partners->count() > 0)
            <div class="row g-4 align-items-center justify-content-center">
                @foreach($partners as $partner)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="partner-card text-center p-4 h-100">
                            @if($partner->url)
                                <a href="{{ $partner->url }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="text-decoration-none"
                                   title="{{ $partner->name }}">
                                    <img src="{{ $partner->logo_url }}" 
                                         alt="{{ $partner->name }}" 
                                         class="img-fluid partner-logo">
                                    <p class="partner-name mt-3 mb-0">{{ $partner->name }}</p>
                                </a>
                            @else
                                <div title="{{ $partner->name }}">
                                    <img src="{{ $partner->logo_url }}" 
                                         alt="{{ $partner->name }}" 
                                         class="img-fluid partner-logo">
                                    <p class="partner-name mt-3 mb-0">{{ $partner->name }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-people" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Em breve, novos parceiros!</p>
            </div>
        @endif
    </div>
</section>

<style>
.partner-card {
    background: white;
    border-radius: 15px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.partner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border-color: #8B5CF6;
}

.partner-logo {
    max-width: 150px;
    max-height: 100px;
    object-fit: contain;
    filter: grayscale(100%);
    transition: all 0.3s ease;
}

.partner-card:hover .partner-logo {
    filter: grayscale(0%);
    transform: scale(1.05);
}

.partner-name {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
    transition: color 0.3s ease;
}

.partner-card:hover .partner-name {
    color: #8B5CF6;
}

.partner-card a {
    display: block;
    color: inherit;
}

@media (max-width: 768px) {
    .partner-logo {
        max-width: 120px;
        max-height: 80px;
    }
    
    .partner-name {
        font-size: 0.8rem;
    }
}
</style>

