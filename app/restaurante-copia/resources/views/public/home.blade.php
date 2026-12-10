@extends('layouts.public')

@section('title', 'Inicio')
@section('meta_description', 'Sabor & Brasa: restaurante de cocina de autor en Lima. Descubre nuestros platos destacados, promociones y una experiencia gastronómica inolvidable.')

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <p class="eyebrow">Bienvenidos a Sabor &amp; Brasa</p>
                <h1>El arte de la buena <span class="accent">comida</span></h1>
                <p class="lead">Sabores auténticos, ingredientes frescos y recetas preparadas con pasión. Una experiencia gastronómica pensada para disfrutarse en cada detalle.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('menu') }}" class="btn btn-gold btn-lg">
                        <i class="bi bi-book me-2"></i>Explorar nuestro menú
                    </a>
                    <a href="#reservar" class="btn btn-outline-light-custom btn-lg">
                        <i class="bi bi-calendar-check me-2"></i>Reservar una mesa
                    </a>
                </div>
                <div class="hero-badges">
                    <div class="hero-badge">
                        <i class="bi bi-star-fill"></i>
                        <span><strong>Calidad</strong> en cada plato</span>
                    </div>
                    <div class="hero-badge">
                        <i class="bi bi-fire"></i>
                        <span><strong>Cocina</strong> a la brasa</span>
                    </div>
                    <div class="hero-badge">
                        <i class="bi bi-heart-fill"></i>
                        <span><strong>Pasión</strong> por el sabor</span>
                    </div>
                </div>
            </div>
        </div>
        <a href="#destacados" class="hero-scroll d-none d-md-block">
            Descubrir
            <span class="mouse"></span>
        </a>
    </section>

    {{-- FEATURES --}}
    <section class="section-padding bg-cream">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-egg-fried"></i></div>
                        <h3>Ingredientes frescos</h3>
                        <p>Seleccionamos productos de calidad cada día para garantizar el mejor sabor en tu mesa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-award"></i></div>
                        <h3>Recetas de autor</h3>
                        <p>Nuestro equipo combina tradición y creatividad para ofrecer platos únicos y memorables.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-cup-hot"></i></div>
                        <h3>Ambiente acogedor</h3>
                        <p>Un espacio pensado para compartir momentos especiales con familia y amigos.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ABOUT PREVIEW --}}
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image-wrap">
                        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=900&q=80" alt="Plato especial de Sabor & Brasa">
                        <div class="about-stamp">Sabor<br>&amp;<br>Brasa</div>
                        <div class="about-experience-badge">
                            <span class="number">10+</span>
                            <span class="label">Años de sabor</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Nuestra historia</p>
                    <h2 class="section-title">Pasión por la cocina, amor por los detalles</h2>
                    <p class="section-lead mb-4">En <strong>Sabor &amp; Brasa</strong> creemos que una buena comida va más allá del plato. Es el aroma que te recibe, la calidez del servicio y el sabor que permanece en la memoria.</p>
                    <p class="text-muted mb-4">Nacimos con el sueño de crear un lugar donde la tradición gastronómica se encuentre con un toque moderno. Cada receta es preparada con dedicación, usando ingredientes frescos y el punto perfecto de la brasa.</p>
                    <ul class="check-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i><span>Ingredientes seleccionados y frescos cada día.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i><span>Platos para todos los gustos: entradas, fondos, bebidas y postres.</span></li>
                        <li><i class="bi bi-check-circle-fill"></i><span>Atención cálida y un ambiente perfecto para compartir.</span></li>
                    </ul>
                    <a href="{{ route('about') }}" class="btn btn-outline-dark-custom">Conocer más sobre nosotros</a>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURED DISHES --}}
    <section class="section-padding bg-soft" id="destacados">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-7">
                    <p class="section-eyebrow">Delicias de la casa</p>
                    <h2 class="section-title mb-0">Nuestros platos destacados</h2>
                    <p class="section-lead mt-3 mb-0">Una selección de favoritos preparados con el sello de Sabor &amp; Brasa. Descubre por qué nuestros clientes siempre quieren volver.</p>
                </div>
                <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('menu') }}" class="btn btn-outline-dark-custom">Ver menú completo <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            @if($featuredProducts->count() > 0)
                <div class="row g-4">
                    @foreach($featuredProducts as $product)
                        <div class="col-md-6 col-lg-4">
                            <article class="dish-card">
                                <div class="dish-img-wrap">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    
                                        @else
                                            @php
                                                $imagenes = [
                                                    'Tequeños de queso' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRKsoQGbp1655HnY6sfTdNPALHvZMK3L4aEvbH-vISEzdEb-2ifDaKsrDpm&s=10',
                                                    'Causa limeña' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQdSa_SSWut8zpcbs9gAtLMm-16gb6m9-dW_62ehOzBPZkVPXwD-0AhEjgJ&s=10',
                                                    'Lomo saltado' => 'https://i.pinimg.com/736x/47/af/ef/47afef2090332ab31ae40854669d8356.jpg',
                                                    'Arroz con mariscos' => 'https://i.pinimg.com/736x/0a/98/6f/0a986f79788de90c380c0d4ff0e670df.jpg',
                                                    'Pollo a la parrilla' => 'https://media.istockphoto.com/id/2213295426/es/foto/muslos-de-pollo-a-la-parrilla-y-muslos-de-pollo-a-la-parrilla-en-llamas.jpg?s=612x612&w=0&k=20&c=-1tAQzoMM36zGSY2TxZKtkaOk9QaFWm9Y1DUTR7N9-k=',
                                                    'Limonada frozen' => 'https://7diasdesabor.com/wp-content/uploads/2022/08/AdobeStock_190152413-scaled.jpeg',
                                                    'Chicha morada' => 'https://t4.ftcdn.net/jpg/11/06/76/63/360_F_1106766394_cmXOvpBVY3DY0YEsFK3Do3fQdHmk9zSW.jpg',
                                                    'Suspiro a la limeña' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQP3SdOZyRoBkeE5MHOvRpIr-g1iAafteIdy3xdEVbuGJDMCoAaivXcvsXs&s=10',
                                                    'Cheesecake de maracuyá' => 'https://comedera.com/wp-content/uploads/sites/9/2026/04/Cheesecake-de-maracuya.webp?w=1200',
                                                ];

                                                $fallback = $imagenes[$product->name] ?? 'URL_DE_IMAGEN_POR_DEFECTO';
                                            @endphp

                                            <img src="{{ $fallback }}" alt="{{ $product->name }}">
                                        @endif   
                                    <span class="dish-badge {{ $product->is_featured ? 'featured' : '' }}">
                                        {{ $product->is_featured ? 'Destacado' : 'Recomendado' }}
                                    </span>
                                </div>
                                <div class="dish-body">
                                    <p class="dish-category">{{ $product->category?->name ?? 'Especialidad' }}</p>
                                    <h3>{{ $product->name }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($product->description, 90) ?: 'Preparado con ingredientes frescos y el toque especial de la casa.' }}</p>
                                    <div class="dish-footer">
                                        <div class="dish-price"><span>S/</span>{{ number_format($product->price, 2) }}</div>
                                        <a href="{{ route('menu') }}" class="btn btn-sm btn-outline-dark-custom py-2 px-3">Ver en menú</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-journal-text display-4 text-gold"></i>
                    <h3 class="mt-3">Pronto tendremos platos destacados</h3>
                    <p class="text-muted mb-0">Estamos preparando nuestra carta. Vuelve en unos momentos.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- PROMOTIONS --}}
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow justify-content-center">Promociones</p>
                <h2 class="section-title">Momentos especiales, sabores únicos</h2>
                <p class="section-lead mx-auto">Aprovecha nuestras propuestas pensadas para que disfrutes más por menos.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="promo-card">
                        <div class="promo-bg" style="background-image: url('https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?auto=format&fit=crop&w=1200&q=80');"></div>
                        <div class="promo-overlay"></div>
                        <div class="promo-content">
                            <span class="promo-tag">Promo de la semana</span>
                            <h3>Parrilla para compartir</h3>
                            <p>Disfruta una selección de cortes a la brasa con guarniciones para 2 personas. Ideal para una noche especial.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="promo-card">
                        <div class="promo-bg" style="background-image: url('https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1200&q=80');"></div>
                        <div class="promo-overlay"></div>
                        <div class="promo-content">
                            <span class="promo-tag">Dulce final</span>
                            <h3>Postre + bebida especial</h3>
                            <p>Completa tu experiencia con nuestros postres artesanales y una bebida de la casa. El cierre perfecto.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="section-padding bg-soft">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow justify-content-center">Testimonios</p>
                <h2 class="section-title">Lo que dicen nuestros clientes</h2>
                <p class="section-lead mx-auto">La mejor recompensa es ver a nuestros clientes disfrutar y volver.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p>"La comida estuvo deliciosa y la atención fue excelente. El lomo saltado es de los mejores que he probado. Sin duda volveré."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">MC</div>
                            <div>
                                <h4>María Castillo</h4>
                                <span>Cliente frecuente</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p>"Un ambiente muy acogedor para ir en familia. Los platos llegaron rápido, bien servidos y con un sabor increíble."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">JR</div>
                            <div>
                                <h4>José Ramírez</h4>
                                <span>Visita en familia</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                        </div>
                        <p>"Me encantó la presentación de los platos y la variedad del menú. El cheesecake de maracuyá fue el broche de oro."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">AL</div>
                            <div>
                                <h4>Andrea López</h4>
                                <span>Amante de los postres</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- RESERVATIONS --}}
    <section class="section-padding bg-cream" id="reservar">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-5">
                    <p class="section-eyebrow">Reservaciones</p>
                    <h2 class="section-title">Reserva tu mesa</h2>
                    <p class="section-lead mb-4">Asegura tu lugar en Sabor &amp; Brasa. Completa el formulario y te confirmaremos tu reservación a la brevedad.</p>
                    <div class="d-grid gap-3">
                        <div class="feature-card d-flex align-items-start gap-3 p-4" style="box-shadow:none;"><div class="feature-icon mb-0" style="width:48px;height:48px;min-width:48px;font-size:1.1rem;"><i class="bi bi-clock-history"></i></div><div><h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">Horario de atención</h3><p class="text-muted mb-0 small">Lunes a domingo, 12:00 pm a 11:00 pm. Última reserva recomendada: 10:00 pm.</p></div></div>
                        <div class="feature-card d-flex align-items-start gap-3 p-4" style="box-shadow:none;"><div class="feature-icon mb-0" style="width:48px;height:48px;min-width:48px;font-size:1.1rem;"><i class="bi bi-people"></i></div><div><h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">Mesas para tu ocasión</h3><p class="text-muted mb-0 small">Reservas para 1 a 20 personas. Para grupos mayores, contáctanos por teléfono.</p></div></div>
                        <div class="feature-card d-flex align-items-start gap-3 p-4" style="box-shadow:none;"><div class="feature-icon mb-0" style="width:48px;height:48px;min-width:48px;font-size:1.1rem;"><i class="bi bi-telephone"></i></div><div><h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">¿Prefieres llamar?</h3><p class="text-muted mb-0 small">También puedes reservar al <a href="tel:+51999999999" class="fw-semibold" style="color:var(--gold-dark);">+51 999 999 999</a>.</p></div></div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="bg-white rounded-4 p-4 p-lg-5" style="box-shadow: var(--shadow); border:1px solid rgba(200,154,91,.1);">
                        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4"><div><h3 class="h4 mb-1">Solicitar reservación</h3><p class="text-muted mb-0 small">Completa tus datos y selecciona fecha, hora y cantidad de personas.</p></div><span class="badge rounded-pill px-3 py-2" style="background:rgba(200,154,91,.12); color:var(--gold-dark);">Sin registro</span></div>
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4"><div class="fw-semibold mb-1">No se pudo enviar la reservación</div><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                        @endif
                        <form method="POST" action="{{ route('reservations.store') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6"><label for="reservation_name" class="form-label fw-semibold">Nombre completo *</label><input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="reservation_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Tu nombre" required>@error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label for="reservation_phone" class="form-label fw-semibold">Teléfono *</label><input type="text" class="form-control @error('phone') is-invalid @enderror" id="reservation_phone" name="phone" value="{{ old('phone') }}" placeholder="Ej. 999 999 999" required>@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><label for="reservation_email" class="form-label fw-semibold">Correo electrónico *</label><input type="email" class="form-control @error('email') is-invalid @enderror" id="reservation_email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-4"><label for="reservation_date" class="form-label fw-semibold">Fecha *</label><input type="date" class="form-control @error('reservation_date') is-invalid @enderror" id="reservation_date" name="reservation_date" value="{{ old('reservation_date') }}" min="{{ now()->toDateString() }}" required>@error('reservation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-4"><label for="reservation_time" class="form-label fw-semibold">Hora *</label><input type="time" class="form-control @error('reservation_time') is-invalid @enderror" id="reservation_time" name="reservation_time" value="{{ old('reservation_time') }}" min="12:00" max="22:00" required>@error('reservation_time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-4"><label for="reservation_people" class="form-label fw-semibold">Personas *</label><input type="number" class="form-control @error('people_count') is-invalid @enderror" id="reservation_people" name="people_count" value="{{ old('people_count', 2) }}" min="1" max="20" required>@error('people_count')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><label for="reservation_notes" class="form-label fw-semibold">Nota (opcional)</label><textarea class="form-control @error('notes') is-invalid @enderror" id="reservation_notes" name="notes" rows="3" placeholder="Ej. cumpleaños, mesa cerca a ventana...">{{ old('notes') }}</textarea>@error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pt-2"><p class="small text-muted mb-0"><i class="bi bi-shield-check me-1 text-gold"></i>Usaremos tus datos solo para gestionar tu reserva.</p><button type="submit" class="btn btn-gold px-4"><i class="bi bi-calendar2-check me-2"></i>Solicitar reserva</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA / CONTACT STRIP --}}
    <section class="cta-banner">
        <div class="cta-bg"></div>
        <div class="container text-center">
            <p class="section-eyebrow justify-content-center" style="color: #e8c98e;">Visítanos</p>
            <h2>¿Listo para una experiencia deliciosa?</h2>
            <p>Te esperamos con los mejores sabores y un ambiente perfecto para compartir. Visítanos hoy mismo o contáctanos para más información.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-gold btn-lg"><i class="bi bi-geo-alt me-2"></i>Cómo llegar</a>
                <a href="tel:+51999999999" class="btn btn-outline-light-custom btn-lg"><i class="bi bi-telephone me-2"></i>Llamar ahora</a>
            </div>
        </div>
    </section>

    {{-- QUICK INFO --}}
    <section class="py-5 bg-cream border-top" style="border-color: #eadfce !important;">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <div class="feature-icon mb-0" style="width:52px;height:52px;min-width:52px;font-size:1.3rem;"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">Dirección</h3>
                            <p class="text-muted mb-0 small">Av. Gourmet 123, Lima, Perú</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <div class="feature-icon mb-0" style="width:52px;height:52px;min-width:52px;font-size:1.3rem;"><i class="bi bi-clock"></i></div>
                        <div>
                            <h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">Horario de atención</h3>
                            <p class="text-muted mb-0 small">Lun - Dom: 12:00 pm - 11:00 pm</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <div class="feature-icon mb-0" style="width:52px;height:52px;min-width:52px;font-size:1.3rem;"><i class="bi bi-telephone"></i></div>
                        <div>
                            <h3 class="h6 mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;">Contacto</h3>
                            <p class="text-muted mb-0 small">+51 999 999 999 &middot; contacto@saborybrasa.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
