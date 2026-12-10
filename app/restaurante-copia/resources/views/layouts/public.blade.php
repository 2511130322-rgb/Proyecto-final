<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Restaurante Sabor & Brasa: cocina de autor, ingredientes frescos y una experiencia gastronómica inolvidable.')">
    <title>@yield('title', 'Inicio') | Sabor & Brasa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/public.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center py-2 small">
            <div class="d-flex gap-4">
                <span><i class="bi bi-geo-alt me-1 text-gold"></i>Av. Gourmet 123, Lima</span>
                <span><i class="bi bi-clock me-1 text-gold"></i>Lun - Dom: 12:00 pm - 11:00 pm</span>
            </div>
            <div class="d-flex gap-3">
                <a href="tel:+51999999999" class="topbar-link"><i class="bi bi-telephone me-1"></i>+51 999 999 999</a>
                <span class="text-white-50">|</span>
                <a href="#" class="topbar-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="topbar-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="topbar-link" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-fire"></i></span>
                <span>
                    <span class="brand-name">Sabor &amp; Brasa</span>
                    <span class="brand-tagline">Cocina de autor</span>
                </span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menú</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contacto</a></li>
                    @auth
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn btn-outline-light px-4" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Panel
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-gold px-4">
                                    <i class="bi bi-box-arrow-right me-1"></i>Salir
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn btn-gold px-4" href="{{ route('login') }}">
                                <i class="bi bi-person-circle me-1"></i>Iniciar sesión
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark"><i class="bi bi-fire"></i></span>
                        <span class="brand-name fs-4">Sabor &amp; Brasa</span>
                    </div>
                    <p class="text-white-75 mb-4">Donde cada plato cuenta una historia. Ingredientes frescos, recetas con pasión y una experiencia que despierta todos tus sentidos.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-btn" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="social-btn" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="footer-title">Páginas</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('about') }}">Nosotros</a></li>
                        <li><a href="{{ route('menu') }}">Menú</a></li>
                        <li><a href="{{ route('contact') }}">Contacto</a></li>
                        @auth
                            <li><a href="{{ route('admin.dashboard') }}">Panel interno</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h5 class="footer-title">Horario</h5>
                    <ul class="footer-links footer-schedule">
                        <li><span>Lunes - Viernes</span><span>12:00 pm - 11:00 pm</span></li>
                        <li><span>Sábados</span><span>12:00 pm - 12:00 am</span></li>
                        <li><span>Domingos</span><span>12:00 pm - 10:00 pm</span></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="footer-title">Contacto</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i><span>Av. Gourmet 123, Lima, Perú</span></li>
                        <li><i class="bi bi-telephone-fill"></i><span>+51 999 999 999</span></li>
                        <li><i class="bi bi-envelope-fill"></i><span>contacto@saborybrasa.com</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3 small">
                <span>&copy; {{ date('Y') }} Sabor &amp; Brasa. Todos los derechos reservados.</span>
                <span class="text-white-50">Hecho con pasión por la buena cocina.</span>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top" id="backToTop" aria-label="Volver arriba"><i class="bi bi-arrow-up"></i></a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/public.js') }}"></script>
    @stack('scripts')
</body>
</html>
