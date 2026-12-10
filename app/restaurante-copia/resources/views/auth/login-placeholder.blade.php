@extends('layouts.public')

@section('title', 'Iniciar sesión')
@section('meta_description', 'Acceso exclusivo para el personal autorizado de Sabor & Brasa.')

@section('content')
    <section class="auth-placeholder">
        <div class="container">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-side h-100">
                        <p class="section-eyebrow" style="color:#e8c98e;">Sabor &amp; Brasa</p>
                        <h2>Panel interno del restaurante</h2>
                        <p>Acceso exclusivo para el personal autorizado. Desde aquí se gestionará el funcionamiento interno del restaurante.</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="auth-card h-100">
                        <div class="text-center mb-4">
                            <span class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.5rem;"><i class="bi bi-fire"></i></span>
                            <p class="section-eyebrow justify-content-center mb-2">Acceso restringido</p>
                            <h1 class="h2 mb-2" style="font-family:'Playfair Display',serif;">Iniciar sesión</h1>
                            <p class="text-muted mb-0">Esta sección será implementada en la <strong>Etapa 4</strong> (autenticación y roles).</p>
                        </div>

                        <div class="alert alert-warning d-flex gap-2" role="alert">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                            <div>
                                <strong>Solo personal autorizado.</strong><br>
                                Los visitantes no tienen acceso al sistema administrativo ni pueden registrarse.
                            </div>
                        </div>

                        <form action="#" method="POST" onsubmit="return false;">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico o usuario</label>
                                <input type="text" id="email" class="form-control" placeholder="correo@restaurante.com" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" id="password" class="form-control" placeholder="••••••••" disabled>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" disabled>
                                    <label class="form-check-label small text-muted" for="remember">Recordar sesión</label>
                                </div>
                                <span class="small text-muted">Mostrar/Ocultar (Etapa 4)</span>
                            </div>
                            <button type="button" class="btn btn-gold w-100" disabled>
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar al sistema
                            </button>
                        </form>

                        <p class="text-center small text-muted mt-4 mb-0">
                            <i class="bi bi-info-circle me-1"></i>Si eres personal y no puedes acceder, contacta al administrador.
                        </p>

                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--gold-dark);"><i class="bi bi-arrow-left me-1"></i>Volver al sitio web</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
