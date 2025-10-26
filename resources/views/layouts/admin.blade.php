<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin') - Shâmia Mendes</title>
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 fs-4 fw-bold border-bottom">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">
                    Admin Panel
                </a>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.countries.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                    <i class="bi bi-globe me-2"></i> Onde atuamos
                </a>
                <a href="{{ route('admin.properties.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                    <i class="bi bi-house-door me-2"></i> Imóveis
                </a>
                <a href="{{ route('admin.curiosities.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.curiosities.*') ? 'active' : '' }}">
                    <i class="bi bi-lightbulb me-2"></i> Curiosidades
                </a>
                <a href="{{ route('admin.financing.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.financing.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack me-2"></i> Financiamentos EUA
                </a>
                <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase me-2"></i> Serviços
                </a>
                <a href="{{ route('admin.about.edit') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                    <i class="bi bi-info-circle me-2"></i> Sobre
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope me-2"></i> Mensagens
                    @php
                        $unreadCount = \App\Models\Contact::where('read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill float-end">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.videos.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-video me-2"></i> Vídeos Sociais
                </a>
                <a href="{{ route('admin.partners.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Parceiros
                </a>
                <a href="{{ route('admin.settings') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear me-2"></i> Configurações
                </a>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="ms-auto">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i> Ver Site
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right"></i> Sair
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        @if(session('success'))
            <div class="toast align-items-center text-white bg-success border-0" role="alert" data-auto-show="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="toast align-items-center text-white bg-danger border-0" role="alert" data-auto-show="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="toast align-items-center text-white bg-danger border-0" role="alert" data-auto-show="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Auto-show and auto-hide toasts
        document.addEventListener('DOMContentLoaded', function() {
            // Wait for Bootstrap to be fully loaded
            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                const toastElements = document.querySelectorAll('[data-auto-show="true"]');
                toastElements.forEach(function(toastEl) {
                    const toast = new bootstrap.Toast(toastEl, {
                        autohide: true,
                        delay: 5000 // 5 seconds
                    });
                    toast.show();
                });
            } else {
                // Fallback: try again after a short delay
                setTimeout(function() {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                        const toastElements = document.querySelectorAll('[data-auto-show="true"]');
                        toastElements.forEach(function(toastEl) {
                            const toast = new bootstrap.Toast(toastEl, {
                                autohide: true,
                                delay: 5000
                            });
                            toast.show();
                        });
                    } else {
                        console.error('Bootstrap Toast not available');
                    }
                }, 500);
            }
        });
    </script>

    <script>
        // Toggle sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('wrapper').classList.toggle('toggled');
        });
    </script>

    @stack('scripts')
</body>
</html>

