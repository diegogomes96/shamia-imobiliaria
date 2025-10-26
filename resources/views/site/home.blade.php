@extends('layouts.site')

@section('title', 'Shâmia Mendes Consultoria Imobiliária')

@section('content')

<!-- 1. HERO/APRESENTAÇÃO -->
<section id="home" class="hero-section" style="background: linear-gradient(135deg, #12395D 0%, #000 100%); min-height: 100vh; display: flex; align-items: center; padding-top: 80px;">
    <div class="container text-white">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                <div class="badge bg-light text-dark mb-3 px-3 py-2">
                    Consultoria imobiliária internacional
                </div>
                
                <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                    Imóveis para Investir
                </h1>
                
                <p class="lead mb-4" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                    Brasil • Portugal • Estados Unidos — consultoria completa e financiamento internacional.
                </p>
                
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="#imoveis" class="btn btn-light btn-lg px-5 smooth-scroll">
                        Ver Imóveis
                    </a>
                    <a href="#financiamento" class="btn btn-outline-light btn-lg px-5 smooth-scroll">
                        Financiamento EUA
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Carrossel de Imóveis em Destaque -->
                @if($highlightedProperties->count() > 0)
                <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($highlightedProperties as $index => $property)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner rounded shadow-lg">
                        @foreach($highlightedProperties as $index => $property)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            @if($property->images->count() > 0)
                                <img src="{{ Storage::url($property->images->first()->path) }}" class="d-block w-100" alt="{{ $property->title }}" style="height: 400px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-block w-100" style="height: 400px;"></div>
                            @endif
                            <div class="carousel-caption bg-dark bg-opacity-75 rounded p-3">
                                <h5>{{ $property->title }}</h5>
                                <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $property->city->name }}, {{ $property->country->name }}</p>
                                <p class="fs-5 fw-bold text-warning mb-0">{{ $property->currency }} {{ number_format($property->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- 2. PAÍSES (ONDE ATUAMOS) -->
<section id="paises" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Onde atuamos</h2>
            <p class="lead text-muted">Brasil, Estados Unidos e Portugal</p>
        </div>
        
        <div class="row g-4">
            @foreach($countries as $country)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-shadow border-0">
                    @if($country->image)
                        <img src="{{ Storage::url($country->image) }}" class="card-img-top" alt="{{ $country->name }}" style="height: 250px; object-fit: cover;">
                    @else
                        @if($country->slug === 'brasil')
                            <img src="https://images.unsplash.com/photo-1483729558449-99ef09a8c325?w=800" class="card-img-top" alt="Brasil" style="height: 250px; object-fit: cover;">
                        @elseif($country->slug === 'estados-unidos')
                            <img src="https://images.unsplash.com/photo-1605723517503-3cadb5818a0c?w=800" class="card-img-top" alt="Estados Unidos" style="height: 250px; object-fit: cover;">
                        @elseif($country->slug === 'portugal')
                            <img src="https://images.unsplash.com/photo-1555881400-74d7acaacd8b?w=800" class="card-img-top" alt="Portugal" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="bg-secondary" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                                <span class="text-white">{{ $country->name }}</span>
                            </div>
                        @endif
                    @endif
                    <div class="card-body text-center">
                        <h3 class="card-title">{{ $country->name }}</h3>
                        <p class="text-muted">{{ $country->properties_count ?? 0 }} imóveis disponíveis</p>
                        <a href="{{ route('site.properties.by-country', $country->slug) }}" class="btn btn-outline-primary">
                            Ver Imóveis
                        </a>
                        @if($country->slug === 'estados-unidos')
                            <a href="#financiamento" class="btn btn-success ms-2 smooth-scroll">
                                Financiamento EUA
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. IMÓVEIS (CARROSSEL + BOTÃO VER MAIS) -->
<section id="imoveis" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Imóveis em destaque</h2>
            <p class="lead text-muted">Uma seleção curada para você</p>
        </div>
        
        @if($highlightedProperties->count() > 0)
        <div id="propertiesCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($highlightedProperties->chunk(3) as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                    <div class="row g-4">
                        @foreach($chunk as $property)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm hover-shadow border-0">
                                @if($property->images->count() > 0)
                                    <img src="{{ Storage::url($property->images->first()->path) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary" style="height: 220px;"></div>
                                @endif
                                <div class="card-body">
                                    <span class="badge bg-primary mb-2">{{ $property->country->name }}</span>
                                    <h5 class="card-title">{{ $property->title }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="bi bi-geo-alt"></i> {{ $property->city->name }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        @if($property->bedrooms)
                                        <span class="text-muted small"><i class="bi bi-door-closed"></i> {{ $property->bedrooms }} quartos</span>
                                        @endif
                                        @if($property->area_m2)
                                        <span class="text-muted small"><i class="bi bi-rulers"></i> {{ $property->area_m2 }}m²</span>
                                        @endif
                                    </div>
                                    <p class="fs-4 fw-bold text-primary mb-3">
                                        {{ $property->currency }} {{ number_format($property->price, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ route('properties.show', $property->slug) }}" class="btn btn-primary w-100">
                                        Ver Detalhes
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#propertiesCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#propertiesCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
            </button>
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('properties.index') }}" class="btn btn-lg btn-outline-primary px-5">
                <i class="bi bi-grid-3x3-gap"></i> Ver Mais Imóveis
            </a>
        </div>
        @else
        <p class="text-center text-muted">Nenhum imóvel em destaque no momento.</p>
        @endif
    </div>
</section>

<!-- 4. CURIOSIDADES -->
<section id="curiosidades" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Curiosidades</h2>
            <p class="lead text-muted">Conteúdo para te ajudar a decidir</p>
        </div>
        
        @if($curiosities->count() > 0)
        <div class="row g-4">
            @foreach($curiosities as $curiosity)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm hover-shadow border-0">
                    @if($curiosity->image)
                        <img src="{{ Storage::url($curiosity->image) }}" class="card-img-top" alt="{{ $curiosity->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary" style="height: 200px;"></div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $curiosity->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($curiosity->content), 120) }}</p>
                        <a href="{{ route('curiosities.show', $curiosity->id) }}" class="btn btn-sm btn-outline-primary">Ler mais</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-muted">Nenhuma curiosidade cadastrada no momento.</p>
        @endif
        
        @if($curiosities->count() > 0)
        <div class="text-center mt-5">
            <a href="{{ route('curiosities.index') }}" class="btn btn-primary btn-lg">
                Ver Todas as Curiosidades <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- 5. SIMULAÇÃO DE FINANCIAMENTO (EUA) -->
<section id="financiamento" class="py-5" style="background: linear-gradient(135deg, #D2691E 0%, #8B4513 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 text-white mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold mb-4">Financie seu imóvel nos EUA</h2>
                <ul class="list-unstyled fs-5">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-warning"></i> LTV até 70%</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-warning"></i> Prazo até 30 anos</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-warning"></i> Taxas competitivas</li>
                </ul>
                <a href="{{ route('financing.us') }}" class="btn btn-light btn-lg">Entenda melhor</a>
            </div>
            
            <div class="col-lg-7">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Simule agora</h4>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form action="{{ route('financing.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Seu nome *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">E-mail *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Telefone</label>
                                    <div class="input-group">
                                        <select name="phone_country" class="form-select" style="max-width: 120px;">
                                            <option value="+55" selected>🇧🇷 +55</option>
                                            <option value="+1">🇺🇸 +1</option>
                                        </select>
                                        <input type="tel" name="phone" class="form-control" placeholder="11 99999-9999">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">WhatsApp *</label>
                                    <div class="input-group">
                                        <select name="whatsapp_country" class="form-select" style="max-width: 120px;">
                                            <option value="+55" selected>🇧🇷 +55</option>
                                            <option value="+1">🇺🇸 +1</option>
                                        </select>
                                        <input type="tel" name="whatsapp" class="form-control" placeholder="11 99999-9999" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Valor do imóvel (USD) *</label>
                                    <input type="text" name="desired_price_usd_display" id="desired_price_usd_display" class="form-control" placeholder="USD 0.00" required>
                                    <input type="hidden" name="desired_price_usd" id="desired_price_usd">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Entrada (USD)</label>
                                    <input type="text" name="down_payment_usd_display" id="down_payment_usd_display" class="form-control" placeholder="USD 0.00">
                                    <input type="hidden" name="down_payment_usd" id="down_payment_usd">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Renda anual (USD)</label>
                                    <input type="text" name="annual_income_usd_display" id="annual_income_usd_display" class="form-control" placeholder="USD 0.00">
                                    <input type="hidden" name="annual_income_usd" id="annual_income_usd">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-send"></i> Enviar simulação
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- 6. SERVIÇOS -->
<section id="servicos" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Serviços</h2>
            <p class="lead text-muted">Como podemos te ajudar?</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm hover-shadow border-0 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-house-add display-1 text-primary mb-3"></i>
                        <h3 class="card-title">Quero Comprar</h3>
                        <p class="card-text text-muted">Seu sonho, nossa busca. Encontramos o imóvel perfeito para o seu momento de vida, seja para morar, investir ou veranear.</p>
                        <a href="#contato" class="btn btn-primary smooth-scroll">Entre em contato</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card h-100 shadow-sm hover-shadow border-0 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-cash-stack display-1 text-success mb-3"></i>
                        <h3 class="card-title">Quero Vender</h3>
                        <p class="card-text text-muted">Atuação no Brasil, Portugal e Flórida (EUA). Encontramos o imóvel perfeito para o seu momento de vida.</p>
                        <a href="#contato" class="btn btn-success smooth-scroll">Fale com um especialista</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. SOBRE NÓS -->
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


    </div>
</section>

<!-- Modal Quem Sou -->
<div class="modal fade" id="aboutModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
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
                        

                    </div>
                </div>
            </div>
            <!-- Galeria Melhorada -->
            @if($about->gallery && count($about->gallery) > 0)
            <div class="modal-body pt-0">
                <hr class="my-4">
                <h5 class="text-primary mb-4 text-center"><i class="bi bi-images"></i> Galeria</h5>
                <div class="row g-3">
                    @foreach($about->gallery as $index => $image)
                    <div class="col-6 col-md-3">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm" style="height: 200px;">
                            <img src="{{ asset('storage/' . $image) }}" 
                                 alt="Galeria {{ $index + 1 }}" 
                                 class="w-100 h-100"
                                 style="object-fit: cover; cursor: pointer; transition: transform 0.3s ease;"
                                 onclick="window.open('{{ asset('storage/' . $image) }}', '_blank')"
                                 onmouseover="this.style.transform='scale(1.1)'"
                                 onmouseout="this.style.transform='scale(1)'">
                            <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                                 style="background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s ease;"
                                 onmouseover="this.style.opacity='1'"
                                 onmouseout="this.style.opacity='0'">
                                <i class="bi bi-zoom-in text-white" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <div class="modal-footer">
                @if($settings && $settings->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp) }}" 
                   target="_blank" 
                   class="btn btn-success btn-lg">
                    <i class="bi bi-whatsapp"></i> Entre em Contato pelo WhatsApp
                </a>
                @else
                <a href="#contato" class="btn btn-primary btn-lg" data-bs-dismiss="modal">
                    <i class="bi bi-chat-dots"></i> Entre em Contato
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- 9. VÍDEOS DAS REDES SOCIAIS -->
@if($videos && $videos->count() > 0)
<section id="videos-sociais" class="py-5 bg-white">
    <div class="container">
        <!-- Título da Seção -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Acompanhe Nosso Conteúdo</h2>
            <p class="lead text-muted">Dicas, novidades e bastidores nas redes sociais</p>
        </div>

        @if($videos->count() <= 4)
        <!-- Layout Simples (até 4 vídeos) -->
        <div class="row g-4">
            @foreach($videos as $video)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="social-video-card position-relative overflow-hidden rounded shadow-sm" style="height: 400px;">
                    <!-- Thumbnail do Vídeo -->
                    <div class="video-thumbnail w-100 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 text-white p-3">
                            <!-- Ícone da Plataforma -->
                            @if($video->platform === 'instagram')
                                <i class="bi bi-instagram" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                <span class="badge bg-danger mb-2">Instagram</span>
                            @elseif($video->platform === 'tiktok')
                                <i class="bi bi-tiktok" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                <span class="badge bg-dark mb-2">TikTok</span>
                            @elseif($video->platform === 'youtube')
                                <i class="bi bi-youtube" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                <span class="badge bg-danger mb-2">YouTube</span>
                            @endif
                            
                            <!-- Título -->
                            <h5 class="text-center mb-3">{{ $video->title }}</h5>
                            
                            <!-- Botão Play -->
                            <div class="play-button" style="width: 60px; height: 60px; background: rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                                <i class="bi bi-play-fill" style="font-size: 2rem; margin-left: 5px;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Overlay com Link -->
                    <a href="{{ $video->url }}" target="_blank" class="video-overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0); transition: background 0.3s ease; text-decoration: none;"
                       onmouseover="this.style.background='rgba(0,0,0,0.3)'"
                       onmouseout="this.style.background='rgba(0,0,0,0)'">
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Carrossel (mais de 4 vídeos) -->
        <div id="socialVideosCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($videos->chunk(4) as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                    <div class="row g-4">
                        @foreach($chunk as $video)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="social-video-card position-relative overflow-hidden rounded shadow-sm" style="height: 400px;">
                                <!-- Thumbnail do Vídeo -->
                                <div class="video-thumbnail w-100 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-white p-3">
                                        <!-- Ícone da Plataforma -->
                                        @if($video->platform === 'instagram')
                                            <i class="bi bi-instagram" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                            <span class="badge bg-danger mb-2">Instagram</span>
                                        @elseif($video->platform === 'tiktok')
                                            <i class="bi bi-tiktok" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                            <span class="badge bg-dark mb-2">TikTok</span>
                                        @elseif($video->platform === 'youtube')
                                            <i class="bi bi-youtube" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                            <span class="badge bg-danger mb-2">YouTube</span>
                                        @endif
                                        
                                        <!-- Título -->
                                        <h5 class="text-center mb-3">{{ $video->title }}</h5>
                                        
                                        <!-- Botão Play -->
                                        <div class="play-button" style="width: 60px; height: 60px; background: rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                                            <i class="bi bi-play-fill" style="font-size: 2rem; margin-left: 5px;"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Overlay com Link -->
                                <a href="{{ $video->url }}" target="_blank" class="video-overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0); transition: background 0.3s ease; text-decoration: none;"
                                   onmouseover="this.style.background='rgba(0,0,0,0.3)'"
                                   onmouseout="this.style.background='rgba(0,0,0,0)'">
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Controles do Carrossel -->
            @if($videos->count() > 4)
            <button class="carousel-control-prev" type="button" data-bs-target="#socialVideosCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon bg-primary rounded-circle p-3" style="filter: none;"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#socialVideosCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon bg-primary rounded-circle p-3" style="filter: none;"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
            
            <!-- Indicadores -->
            <div class="carousel-indicators" style="bottom: -50px;">
                @foreach($videos->chunk(4) as $chunkIndex => $chunk)
                <button type="button" data-bs-target="#socialVideosCarousel" data-bs-slide-to="{{ $chunkIndex }}" class="{{ $chunkIndex === 0 ? 'active' : '' }}" style="background-color: #0d6efd;"></button>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>
</section>
@endif

<style>
.hover-zoom {
    overflow: hidden;
}
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transition: box-shadow 0.3s ease;
}
.social-video-card {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.social-video-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.2) !important;
}
.social-video-card:hover .play-button {
    background: rgba(255,255,255,0.5);
    transform: scale(1.1);
}
.play-button {
    transition: all 0.3s ease;
}
</style>

<!-- 10. PARCEIROS -->
@if($partners->count() > 0)
<section id="parceiros" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Parceiros</h2>
            <p class="lead text-muted">Corretores e imobiliárias parceiras</p>
        </div>
        
        <div id="partnersCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($partners->chunk(4) as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                    <div class="row g-4 justify-content-center">
                        @foreach($chunk as $partner)
                        <div class="col-6 col-md-3 text-center">
                            <div class="card border-0 shadow-sm hover-shadow p-3">
                                @if($partner->logo)
                                    <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="img-fluid" style="max-height: 100px; object-fit: contain;">
                                @else
                                    <div class="bg-light p-4 rounded">
                                        <h5>{{ $partner->name }}</h5>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#partnersCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#partnersCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
            </button>
        </div>
    </div>
</section>
@endif

<!-- 10. CONTATO -->
<section id="contato" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Fale com a Shâmia</h2>
            <p class="lead text-muted">Conte o que você busca e nós garimpamos para você</p>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Envie uma mensagem</h4>
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Seu nome *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">E-mail *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">WhatsApp</label>
                                <input type="tel" name="whatsapp" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Me conte sobre o imóvel ideal... *</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send"></i> Enviar mensagem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Shâmia Mendes Consultoria Imobiliária</h4>
                        <p class="mb-4">Atuação no Brasil, Portugal e Estados Unidos. Seu sonho, nossa busca. Encontramos o imóvel perfeito para o seu momento de vida, seja para morar, investir ou veranear.</p>
                        
                        <div class="mb-3">
                            <h5><i class="bi bi-whatsapp text-success"></i> WhatsApp</h5>
                            <a href="https://wa.me/5511999999999" class="btn btn-success">
                                <i class="bi bi-whatsapp"></i> Fale no WhatsApp
                            </a>
                        </div>
                        
                        <div class="mb-3">
                            <h5><i class="bi bi-whatsapp text-success"></i> E-mail</h5>
                            <p>contato@shamiamendes.com</p>
                        </div>
                        
                        <div class="mb-3">
                            <h5><i class="bi bi-share"></i> Redes Sociais</h5>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-primary"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="btn btn-outline-primary"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="btn btn-outline-primary"><i class="bi bi-youtube"></i></a>
                                <a href="#" class="btn btn-outline-primary"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Botão Voltar ao Topo (Peixe Prateado) -->
<a href="#home" class="back-to-top smooth-scroll" id="backToTop">
    <img src="{{ asset('images/fish-icon.png') }}" alt="Voltar ao topo" class="fish-icon">
</a>

@endsection

@push('scripts')
<script>
// Smooth scroll para links âncora
document.querySelectorAll('a.smooth-scroll').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Mostrar/ocultar botão voltar ao topo
window.addEventListener('scroll', function() {
    const backToTop = document.getElementById('backToTop');
    if (window.pageYOffset > 300) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

// Máscara de dinheiro USD - Versão Corrigida
function formatCurrencyDisplay(value) {
    if (!value) return '';
    
    // Remove tudo exceto números
    let number = value.replace(/\D/g, '');
    
    if (!number) return '';
    
    // Converte para número e divide por 100 para ter centavos
    let num = parseFloat(number) / 100;
    
    // Formata com separadores de milhar e 2 casas decimais
    return 'USD ' + num.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function setupCurrencyInput(displayId, hiddenId) {
    const displayInput = document.getElementById(displayId);
    const hiddenInput = document.getElementById(hiddenId);
    
    if (!displayInput || !hiddenInput) return;
    
    displayInput.addEventListener('input', function(e) {
        let value = e.target.value;
        
        // Remove tudo exceto números
        let cleanValue = value.replace(/\D/g, '');
        
        if (!cleanValue) {
            displayInput.value = '';
            hiddenInput.value = '';
            return;
        }
        
        // Calcula o valor real (divide por 100)
        let realValue = (parseFloat(cleanValue) / 100).toFixed(2);
        
        // Atualiza o campo hidden com o valor numérico
        hiddenInput.value = realValue;
        
        // Formata e exibe
        displayInput.value = formatCurrencyDisplay(cleanValue);
    });
    
    displayInput.addEventListener('focus', function(e) {
        // Remove o prefixo USD ao focar para facilitar edição
        if (e.target.value.startsWith('USD ')) {
            let numValue = hiddenInput.value;
            if (numValue) {
                // Converte de volta para centavos para exibição
                let cents = Math.round(parseFloat(numValue) * 100).toString();
                e.target.value = formatCurrencyDisplay(cents);
            }
        }
    });
    
    displayInput.addEventListener('blur', function(e) {
        if (!e.target.value || e.target.value === 'USD 0.00') {
            e.target.value = '';
            hiddenInput.value = '';
        }
    });
}

// Aplica máscara nos campos de moeda
setupCurrencyInput('desired_price_usd_display', 'desired_price_usd');
setupCurrencyInput('down_payment_usd_display', 'down_payment_usd');
setupCurrencyInput('annual_income_usd_display', 'annual_income_usd');
</script>
@endpush

