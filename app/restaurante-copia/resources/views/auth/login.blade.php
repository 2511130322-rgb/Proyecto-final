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
                        <p>Acceso exclusivo para el personal autorizado. Inicia sesión para gestionar la operación diaria del restaurante según tu rol.</p>
                        <div class="mt-4 pt-2 d-grid gap-3" style="max-width: 320px;">
                            <div class="d-flex align-items-start gap-3">
                                <span class="contact-icon" style="width:40px;height:40px;font-size:1rem;background:rgba(255,255,255,.1);color:#f2c879;"><i class="bi bi-shield-lock"></i></span>
                                <div>
                                    <div class="fw-semibold">Acceso seguro</div>
                                    <div class="small" style="color:rgba(255,244,227,.72);">Sesión protegida y validada.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="contact-icon" style="width:40px;height:40px;font-size:1rem;background:rgba(255,255,255,.1);color:#f2c879;"><i class="bi bi-people"></i></span>
                                <div>
                                    <div class="fw-semibold">Acceso por rol</div>
                                    <div class="small" style="color:rgba(255,244,227,.72);">Administrador, cajero, mesero y cocinero.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="auth-card h-100">
                        <div class="text-center mb-4">
                            <span class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.5rem;"><i class="bi bi-fire"></i></span>
                            <p class="section-eyebrow justify-content-center mb-2">Acceso del personal</p>
                            <h1 class="h2 mb-2" style="font-family:'Playfair Display',serif;">Iniciar sesión</h1>
                            <p class="text-muted-soft mb-0">Ingresa tus credenciales para acceder al sistema.</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('status') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <div class="fw-semibold mb-1">No se pudo iniciar sesión</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <a href="{{ route('auth.google.redirect') }}" class="btn w-100 justify-content-center mb-3" style="background:#fff;border:1px solid #d8d2ca;color:#3c2f28;font-weight:700;padding:.85rem 1rem;border-radius:.6rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48" class="me-2" aria-hidden="true"><path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.654 32.657 29.223 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238C29.211 35.091 26.715 36 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg>
                            Continuar con Google
                        </a>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <hr class="flex-grow-1 m-0" style="border-color:#e5ddd2;">
                            <span class="small text-muted-soft">o ingresa con tu cuenta</span>
                            <hr class="flex-grow-1 m-0" style="border-color:#e5ddd2;">
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="login" class="form-label">Correo o usuario</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                                    <input
                                        type="text"
                                        id="login"
                                        name="login"
                                        class="form-control @error('login') is-invalid @enderror"
                                        value="{{ old('login') }}"
                                        placeholder="admin@restaurante.com"
                                        autocomplete="username"
                                        required
                                        autofocus
                                    >
                                </div>
                                @error('login')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Ingresa tu contraseña"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Mostrar contraseña" aria-pressed="false">
                                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                                    <label class="form-check-label" for="remember">Recordar sesión</label>
                                </div>
                                <span class="small text-muted-soft"><i class="bi bi-info-circle me-1"></i>Uso interno del personal</span>
                            </div>

                            <button type="submit" class="btn btn-brand w-100 justify-content-center">
                                <i class="bi bi-box-arrow-in-right"></i> Ingresar al sistema
                            </button>
                        </form>

                        <div class="mt-4 pt-3 border-top text-center">
                            <a href="{{ route('home') }}" class="small text-decoration-none" style="color: var(--brand);">
                                <i class="bi bi-arrow-left me-1"></i>Volver al sitio público
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (!button || !input || !icon) return;

            button.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(isHidden));
                button.setAttribute('aria-label', isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña');
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
@endsection
