<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') | {{ config('app.name', 'Restaurante') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/public.css') }}" rel="stylesheet">
    <style>
        :root { --panel-bg: #f6f1ea; --panel-ink:#2b211b; --panel-side:#2f1f18; --panel-side-2:#3b271f; }
        body.admin-body { background: linear-gradient(180deg, #fbf7f2 0%, #f2ebe2 100%); color: var(--panel-ink); }
        .admin-shell { min-height: 100vh; }
        .admin-sidebar { background: linear-gradient(180deg, var(--panel-side) 0%, #1f1511 100%); color: #f8efe4; min-height: 100vh; position: sticky; top: 0; }
        .admin-sidebar .brand-mark { box-shadow: none; }
        .admin-nav-link { color: rgba(248,239,228,.82); text-decoration: none; display: flex; align-items: center; gap: .75rem; padding: .8rem 1rem; border-radius: .9rem; font-weight: 600; }
        .admin-nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .admin-nav-link.active { background: rgba(215,159,75,.18); color: #fff; border: 1px solid rgba(215,159,75,.25); }
        .admin-nav-link .bi { color: #f2c879; font-size: 1.05rem; }
        .admin-topbar { background: rgba(255,251,246,.86); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(70,40,25,.08); }
        .admin-card { background: #fffaf5; border: 1px solid rgba(70,40,25,.08); border-radius: 1.25rem; box-shadow: 0 10px 30px rgba(50,30,20,.05); }
        .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; background: rgba(180,90,42,.1); color: var(--brand); font-size: 1.2rem; }
        .role-badge { background: rgba(215,159,75,.18); color: #7a3e1d; border: 1px solid rgba(215,159,75,.28); font-weight: 700; }
        .module-card { border: 1px solid rgba(70,40,25,.08); border-radius: 1rem; background: #fff; height: 100%; }
        .sidebar-muted { color: rgba(248,239,228,.68); }
        .admin-content { padding: 1.5rem; }
        .nav-section-label { padding: .75rem 1rem .25rem; font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; color: rgba(248,239,228,.62); font-weight: 800; }
        @media (max-width: 991.98px) {
            .admin-sidebar { min-height: auto; position: static; }
            .admin-content { padding: 1rem; }
        }
    </style>
</head>
<body class="admin-body">
    @php
        $authUser = auth()->user();
        $roleSlug = $authUser?->role?->slug;
        $navModules = \App\Support\RoleAccess::navigationForRole($roleSlug);
    @endphp
    <div class="container-fluid admin-shell p-0">
        <div class="row g-0 min-vh-100">
            <aside class="col-lg-3 col-xl-2 admin-sidebar p-3 p-lg-4">
                <a class="d-flex align-items-center gap-3 text-decoration-none text-white mb-4" href="{{ route('admin.dashboard') }}">
                    <span class="brand-mark"><i class="bi bi-fire"></i></span>
                    <span>
                        <span class="d-block fw-bold" style="font-family:'Playfair Display',serif; font-size:1.35rem; line-height:1;">Sabor &amp; Brasa</span>
                        <small class="sidebar-muted">SysMenu</small>
                    </span>
                </a>

                <div class="mb-4 p-3 rounded-4" style="background: rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.06);">
                    <div class="small sidebar-muted mb-1">Sesión iniciada como</div>
                    <div class="fw-semibold">{{ $authUser?->name }}</div>
                    <div class="small" style="color:#f2c879;">{{ $authUser?->role?->name ?? 'Sin rol' }}</div>
                </div>

                <nav class="d-grid gap-1">
                    <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                    </a>

                    @if (!empty($navModules))
                        <div class="nav-section-label">Módulos</div>
                        @foreach ($navModules as $module)
                            <a class="admin-nav-link {{ request()->routeIs($module['route']) ? 'active' : '' }}" href="{{ route($module['route']) }}">
                                <i class="bi {{ $module['icon'] }}"></i>
                                <span class="d-flex align-items-center justify-content-between gap-2 w-100">
                                    <span>{{ $module['label'] }}</span>
                                    @if ($module['stage'] !== 'Disponible')
                                        <small class="sidebar-muted" style="font-size:.68rem;">{{ $module['stage'] }}</small>
                                    @endif
                                </span>
                            </a>
                        @endforeach
                    @endif
                </nav>

                <div class="mt-4 pt-4 border-top border-light border-opacity-10">
                    <a class="admin-nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                        <i class="bi bi-globe2"></i> <span>Ver sitio público</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="admin-nav-link w-100 border-0 bg-transparent text-start">
                            <i class="bi bi-box-arrow-right"></i> <span>Cerrar sesión</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="col-lg-9 col-xl-10">
                <header class="admin-topbar px-3 px-lg-4 py-3">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div>
                            <p class="section-eyebrow mb-1">Panel interno</p>
                            <h1 class="h3 mb-0" style="font-family:'Playfair Display',serif;">@yield('page_title', 'Dashboard')</h1>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge role-badge rounded-pill px-3 py-2">
                                <i class="bi bi-shield-check me-1"></i>{{ $authUser?->role?->name ?? 'Sin rol' }}
                            </span>
                        </div>
                    </div>
                </header>

                <main class="admin-content">
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                    @endif
                    @if (session('status'))
                        <div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
