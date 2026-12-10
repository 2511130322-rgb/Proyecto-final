@extends('layouts.public')

@section('title', 'Contacto')
@section('meta_description', 'Contáctanos en Sabor & Brasa. Encuentra nuestra dirección, teléfono, horarios y envíanos un mensaje. Estamos listos para atenderte.')

@section('content')
    {{-- PAGE HERO --}}
    <section class="page-hero">
        <div class="page-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contacto</li>
                </ol>
            </nav>
            <p class="section-eyebrow" style="color: #e8c98e;">Hablemos</p>
            <h1>Estamos aquí para atenderte</h1>
            <p>¿Tienes una consulta, sugerencia o quieres visitarnos? Escríbenos o acércate a nuestro local.</p>
        </div>
    </section>

    {{-- CONTACT INFO CARDS --}}
    <section class="section-padding pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <h3>Dirección</h3>
                            <p>Av. Gourmet 123, Lima, Perú</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                        <div>
                            <h3>Teléfono</h3>
                            <p><a href="tel:+51999999999">+51 999 999 999</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <h3>Correo</h3>
                            <p><a href="mailto:contacto@saborybrasa.com">contacto@saborybrasa.com</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="bi bi-clock"></i></div>
                        <div>
                            <h3>Horario</h3>
                            <p>Lun - Dom: 12:00 pm - 11:00 pm</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FORM + DETAILS --}}
    <section class="section-padding pt-4">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <div class="contact-form-wrap">
                        <p class="section-eyebrow">Envíanos un mensaje</p>
                        <h2 class="section-title" style="font-size: 2.2rem;">¿Cómo podemos ayudarte?</h2>
                        <p class="text-muted mb-4">Completa el formulario y te responderemos lo antes posible.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Por favor corrige los siguientes campos:</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Tu nombre" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Teléfono (opcional)</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+51 999 999 999">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Asunto (opcional)</label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Motivo de tu mensaje">
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Mensaje <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" placeholder="Escribe tu mensaje aquí..." required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12 d-flex flex-column flex-sm-row align-items-sm-center gap-3 pt-2">
                                    <button type="submit" class="btn btn-gold">
                                        <i class="bi bi-send me-2"></i>Enviar mensaje
                                    </button>
                                    <span class="small text-muted"><i class="bi bi-shield-check me-1"></i>Tu información se usará solo para responder tu consulta.</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="h-100 d-flex flex-column gap-4">
                        <div class="contact-form-wrap">
                            <h3 class="h4 mb-3" style="font-family:'Playfair Display',serif;">Horarios de atención</h3>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:#eee3d5 !important;">
                                    <span class="fw-semibold">Lunes - Viernes</span>
                                    <span class="text-muted">12:00 pm - 11:00 pm</span>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:#eee3d5 !important;">
                                    <span class="fw-semibold">Sábados</span>
                                    <span class="text-muted">12:00 pm - 12:00 am</span>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:#eee3d5 !important;">
                                    <span class="fw-semibold">Domingos</span>
                                    <span class="text-muted">12:00 pm - 10:00 pm</span>
                                </li>
                                <li class="d-flex justify-content-between py-2">
                                    <span class="fw-semibold">Feriados</span>
                                    <span class="text-gold fw-semibold">Atención especial</span>
                                </li>
                            </ul>
                        </div>

                        <div class="contact-form-wrap">
                            <h3 class="h4 mb-3" style="font-family:'Playfair Display',serif;">Síguenos</h3>
                            <p class="text-muted mb-3">Entérate de nuestras novedades, promociones y platos del día en redes sociales.</p>
                            <div class="d-flex gap-2">
                                <a href="#" class="social-btn" style="background:#1d1814; border-color:#1d1814;" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="social-btn" style="background:#1d1814; border-color:#1d1814;" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="social-btn" style="background:#1d1814; border-color:#1d1814;" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                                <a href="https://wa.me/51999999999" class="social-btn" style="background:#1d1814; border-color:#1d1814;" aria-label="WhatsApp" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>
                            </div>
                        </div>

                        <div class="p-4 rounded-4" style="background: var(--bg-soft); border: 1px solid #eadfce;">
                            <div class="d-flex gap-3">
                                <i class="bi bi-info-circle-fill text-gold fs-4"></i>
                                <div>
                                    <h4 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">¿Buscas el panel interno?</h4>
                                    <p class="small text-muted mb-2">El acceso al sistema es exclusivo para personal autorizado del restaurante.</p>
                                    <a href="{{ route('login') }}" class="small fw-semibold text-decoration-none" style="color: var(--gold-dark);">Ir a iniciar sesión <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MAP --}}
    <section class="pb-5">
        <div class="container">
            <div class="text-center mb-4">
                <p class="section-eyebrow justify-content-center">Ubicación</p>
                <h2 class="section-title">Encuéntranos fácilmente</h2>
                <p class="section-lead mx-auto">Visítanos en Av. Gourmet 123, Lima. ¡Te esperamos!</p>
            </div>
            <div class="map-wrap">
                <iframe
                    src="https://www.google.com/maps?q=Plaza%20Mayor%20de%20Lima&z=15&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Ubicación de Sabor & Brasa en Lima"
                    allowfullscreen>
                </iframe>
            </div>
            <p class="small text-muted mt-3 mb-0"><i class="bi bi-geo-alt me-1 text-gold"></i>Referencia: Av. Gourmet 123, Lima, Perú (puedes actualizar esta ubicación con la dirección real del negocio).</p>
        </div>
    </section>
@endsection
