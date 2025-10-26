<!-- 8. SOBRE NÓS -->
@if($about)
<section id="sobre" class="py-5 bg-light">
    <div class="container">
        <!-- Título Criativo da Seção -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Conheça Sua Parceira Imobiliária</h2>
            <p class="lead text-muted">Expertise Internacional em Consultoria Imobiliária</p>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                @if($about->profile_image)
                    <img src="{{ asset('storage/' . $about->profile_image) }}" 
                         alt="{{ $about->title }}" 
                         class="img-fluid rounded shadow-lg"
                         style="width: 100%; height: 500px; object-fit: cover;">
                @else
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800" 
                         alt="Sobre Nós" 
                         class="img-fluid rounded shadow-lg"
                         style="width: 100%; height: 500px; object-fit: cover;">
                @endif
            </div>
            <div class="col-lg-6">
                @if($about->subtitle)
                <div class="mb-3">
                    <span class="badge bg-primary px-3 py-2">{{ $about->subtitle }}</span>
                </div>
                @endif
                <h2 class="display-5 fw-bold mb-4">{{ $about->title }}</h2>
                <p class="lead mb-4" style="text-align: justify;">{{ Str::limit($about->content, 300) }}</p>
                
                @if($about->years_experience > 0 || $about->countries_count > 0 || $about->clients_count > 0)
                <div class="row g-3 mb-4">
                    @if($about->years_experience > 0)
                    <div class="col-4">
                        <div class="text-center p-3 bg-white rounded shadow-sm">
                            <h3 class="display-6 fw-bold text-primary mb-0">{{ $about->years_experience }}+</h3>
                            <p class="text-muted mb-0 small">Anos de Experiência</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($about->countries_count > 0)
                    <div class="col-4">
                        <div class="text-center p-3 bg-white rounded shadow-sm">
                            <h3 class="display-6 fw-bold text-primary mb-0">{{ $about->countries_count }}</h3>
                            <p class="text-muted mb-0 small">Países</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($about->clients_count > 0)
                    <div class="col-4">
                        <div class="text-center p-3 bg-white rounded shadow-sm">
                            <h3 class="display-6 fw-bold text-primary mb-0">{{ $about->clients_count }}+</h3>
                            <p class="text-muted mb-0 small">Clientes</p>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
                
                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#aboutModal">
                    <i class="bi bi-person-circle"></i> Quem Sou
                </button>
            </div>
        </div>

        <!-- Galeria de Imagens -->
        @if($about->gallery && count($about->gallery) > 0)
        <div class="row g-3 mt-4">
            @foreach($about->gallery as $index => $image)
                @if($index < 4)
                <div class="col-6 col-md-3">
                    <div class="position-relative overflow-hidden rounded shadow hover-zoom" style="height: 250px;">
                        <img src="{{ asset('storage/' . $image) }}" 
                             alt="Galeria {{ $index + 1 }}" 
                             class="w-100 h-100" 
                             style="object-fit: cover; transition: transform 0.3s ease;"
                             onmouseover="this.style.transform='scale(1.1)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif
    </div>
</section>

<!-- Modal Quem Sou -->
<div class="modal fade" id="aboutModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-person-circle"></i> Sobre {{ explode(' ', $about->title)[0] }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        @if($about->profile_image)
                            <img src="{{ asset('storage/' . $about->profile_image) }}" 
                                 alt="{{ $about->title }}" 
                                 class="img-fluid rounded-circle shadow mb-3"
                                 style="width: 200px; height: 200px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 200px; height: 200px;">
                                <i class="bi bi-person-circle" style="font-size: 6rem; color: white;"></i>
                            </div>
                        @endif
                        
                        @if($about->years_experience > 0 || $about->countries_count > 0 || $about->clients_count > 0)
                        <div class="mt-3">
                            @if($about->years_experience > 0)
                            <p class="mb-1"><strong>{{ $about->years_experience }}+</strong> anos de experiência</p>
                            @endif
                            @if($about->countries_count > 0)
                            <p class="mb-1"><strong>{{ $about->countries_count }}</strong> países de atuação</p>
                            @endif
                            @if($about->clients_count > 0)
                            <p class="mb-0"><strong>{{ $about->clients_count }}+</strong> clientes atendidos</p>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div style="text-align: justify; line-height: 1.8;">
                            {!! nl2br(e($about->content)) !!}
                        </div>
                        
                        @if($about->gallery && count($about->gallery) > 0)
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="bi bi-images"></i> Galeria</h6>
                        <div class="row g-2">
                            @foreach($about->gallery as $index => $image)
                                @if($index < 6)
                                <div class="col-4">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="Galeria {{ $index + 1 }}" 
                                         class="img-thumbnail"
                                         style="width: 100%; height: 100px; object-fit: cover; cursor: pointer;"
                                         onclick="window.open('{{ asset('storage/' . $image) }}', '_blank')">
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#contato" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="bi bi-chat-dots"></i> Entre em Contato
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<style>
.hover-zoom {
    overflow: hidden;
}
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transition: box-shadow 0.3s ease;
}
</style>
