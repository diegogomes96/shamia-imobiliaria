<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Shâmia Mendes - Consultoria Imobiliária')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    
    <style>
        :root {
            --color-primary: {{ $settings->color_primary ?? '#12395D' }};
            --color-secondary: {{ $settings->color_secondary ?? '#C0C0C0' }};
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    @if($settings && $settings->logo)
                        <img src="{{ Storage::url($settings->logo) }}" alt="Shâmia Mendes" height="40">
                    @else
                        <span class="fw-bold fs-4">Shâmia Mendes</span>
                    @endif
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#paises' : '/#paises' }}">Onde atuamos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#imoveis' : '/#imoveis' }}">Imóveis</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#curiosidades' : '/#curiosidades' }}">Curiosidades</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#financiamento' : '/#financiamento' }}">Financiamento EUA</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#servicos' : '/#servicos' }}">Serviços</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#sobre' : '/#sobre' }}">Sobre</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->is('/') ? '#contato' : '/#contato' }}">Contato</a>
                        </li>
                        @if($settings && $settings->whatsapp)
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm ms-2" href="https://wa.me/{{ $settings->whatsapp }}" target="_blank">
                                <i class="bi bi-whatsapp"></i> Fale no WhatsApp
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Redes Sociais</h5>
                    @if($settings && $settings->social_links)
                        <div class="social-links">
                            @if(isset($settings->social_links['instagram']))
                                <a href="{{ $settings->social_links['instagram'] }}" target="_blank" class="text-white me-3">
                                    <i class="bi bi-instagram fs-4"></i>
                                </a>
                            @endif
                            @if(isset($settings->social_links['facebook']))
                                <a href="{{ $settings->social_links['facebook'] }}" target="_blank" class="text-white me-3">
                                    <i class="bi bi-facebook fs-4"></i>
                                </a>
                            @endif
                            @if(isset($settings->social_links['linkedin']))
                                <a href="{{ $settings->social_links['linkedin'] }}" target="_blank" class="text-white me-3">
                                    <i class="bi bi-linkedin fs-4"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Contato</h5>
                    @if($settings)
                        @if($settings->whatsapp)
                            <p><i class="bi bi-whatsapp"></i> WhatsApp: {{ $settings->whatsapp }}</p>
                        @endif
                        @if($settings->email)
                            <p><i class="bi bi-envelope"></i> {{ $settings->email }}</p>
                        @endif
                        @if($settings->address)
                            <p><i class="bi bi-geo-alt"></i> {{ $settings->address }}</p>
                        @endif
                    @endif
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} Shâmia Mendes Consultoria Imobiliária. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop">
        <img src="/images/fish-icon.png" alt="Voltar ao topo" class="fish-icon">
    </a>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });
        
        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Show success message if exists -->
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sucesso!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: 'var(--color-primary)',
            timer: 5000,
            timerProgressBar: true
        });
    </script>
    @endif
    
    @stack('scripts')
</body>
</html>

