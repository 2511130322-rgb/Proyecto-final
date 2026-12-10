@extends('layouts.public')

@section('title', 'Nosotros')
@section('meta_description', 'Conoce la historia, misión, visión y valores de Sabor & Brasa. Un restaurante donde la pasión por la cocina se siente en cada plato.')

@section('content')
    {{-- PAGE HERO --}}
    <section class="page-hero">
        <div class="page-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nosotros</li>
                </ol>
            </nav>
            <p class="section-eyebrow" style="color: #e8c98e;">Nuestra esencia</p>
            <h1>Más que un restaurante, una experiencia</h1>
            <p>Conoce la historia, los valores y la pasión que dan vida a cada plato de Sabor &amp; Brasa.</p>
        </div>
    </section>

    {{-- STORY --}}
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1000&q=80" alt="Interior del restaurante Sabor & Brasa" class="story-image">
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Nuestra historia</p>
                    <h2 class="section-title">Una pasión que nació entre fogones</h2>
                    <p class="text-muted mb-3">Sabor &amp; Brasa nació del sueño de compartir recetas auténticas en un espacio donde cada persona se sienta como en casa. Lo que comenzó como una pequeña cocina familiar se convirtió en un lugar donde la tradición y la creatividad se encuentran.</p>
                    <p class="text-muted mb-3">Creemos que la buena comida tiene el poder de reunir a las personas. Por eso cuidamos cada detalle: desde la selección de ingredientes frescos hasta el punto perfecto de la brasa y la calidez con la que recibimos a cada visitante.</p>
                    <p class="text-muted mb-4">Hoy seguimos con la misma esencia: servir platos que cuentan historias, despertar sonrisas y convertir cada visita en un momento para recordar.</p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--bg-soft);">
                                <div class="h3 mb-1 text-gold" style="font-family:'Playfair Display',serif;">100%</div>
                                <div class="small text-muted fw-semibold">Ingredientes frescos</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--bg-soft);">
                                <div class="h3 mb-1 text-gold" style="font-family:'Playfair Display',serif;">10+</div>
                                <div class="small text-muted fw-semibold">Años de experiencia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MISSION / VISION --}}
    <section class="section-padding bg-soft">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow justify-content-center">Lo que nos mueve</p>
                <h2 class="section-title">Misión y visión</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mvv-card">
                        <span class="mvv-icon"><i class="bi bi-bullseye"></i></span>
                        <h3>Misión</h3>
                        <p>Brindar una experiencia gastronómica memorable, ofreciendo platos preparados con ingredientes frescos y de calidad, en un ambiente cálido y acogedor. Buscamos superar las expectativas de nuestros clientes a través de un servicio atento, sabores auténticos y una pasión constante por la buena cocina.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mvv-card">
                        <span class="mvv-icon"><i class="bi bi-eye"></i></span>
                        <h3>Visión</h3>
                        <p>Ser reconocidos como el restaurante preferido de la ciudad por nuestra calidad, sabor y atención, convirtiéndonos en un referente gastronómico que inspira confianza y fidelidad. Aspiramos a crecer sin perder nuestra esencia: cocinar con pasión y servir con el corazón.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow justify-content-center">Nuestros valores</p>
                <h2 class="section-title">Los principios que nos guían</h2>
                <p class="section-lead mx-auto">Cada decisión que tomamos en Sabor &amp; Brasa está inspirada en estos valores.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-heart"></i></div>
                        <h3>Pasión</h3>
                        <p>Amamos lo que hacemos y ponemos el corazón en cada plato que servimos.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-gem"></i></div>
                        <h3>Calidad</h3>
                        <p>Seleccionamos los mejores ingredientes para garantizar sabor y frescura.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-people"></i></div>
                        <h3>Cercanía</h3>
                        <p>Recibimos a cada cliente con calidez, respeto y una sonrisa genuina.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-shield-check"></i></div>
                        <h3>Compromiso</h3>
                        <p>Trabajamos cada día para ofrecer una experiencia consistente y memorable.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- GALLERY / EXPERIENCE --}}
    <section class="section-padding bg-soft">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-7">
                    <p class="section-eyebrow">Nuestro espacio</p>
                    <h2 class="section-title mb-0">Un ambiente hecho para disfrutar</h2>
                    <p class="section-lead mt-3 mb-0">Cada rincón de Sabor &amp; Brasa está pensado para que te sientas cómodo y vivas una experiencia gastronómica completa.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80" alt="Ambiente del restaurante" class="gallery-img tall">
                </div>
                <div class="col-md-6">
                    <div class="row g-4">
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1000&q=80" alt="Mesa servida en el restaurante" class="gallery-img">
                        </div>
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=80" alt="Platos gourmet" class="gallery-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- EXPERIENCE BANNER --}}
    <section class="cta-banner">
        <div class="cta-bg" style="background-image: linear-gradient(rgba(20,16,13,.72), rgba(20,16,13,.72)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="container text-center">
            <p class="section-eyebrow justify-content-center" style="color: #e8c98e;">La experiencia Sabor &amp; Brasa</p>
            <h2>Sabores que se recuerdan</h2>
            <p>Te invitamos a descubrir nuestra carta y disfrutar de platos preparados con dedicación, en un ambiente que se siente como hogar.</p>
            <a href="{{ route('menu') }}" class="btn btn-gold btn-lg"><i class="bi bi-book me-2"></i>Explorar el menú</a>
        </div>
    </section>
@endsection
