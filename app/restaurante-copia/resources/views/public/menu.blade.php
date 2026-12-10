@extends('layouts.public')

@section('title', 'Menú')
@section('meta_description', 'Explora nuestro menú: entradas, platos principales, bebidas y postres preparados con ingredientes frescos y el sabor de Sabor & Brasa.')

@section('content')
    {{-- PAGE HERO --}}
    <section class="page-hero">
        <div class="page-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Menú</li>
                </ol>
            </nav>
            <p class="section-eyebrow" style="color: #e8c98e;">Nuestra carta</p>
            <h1>Sabores que enamoran</h1>
            <p>Descubre nuestra selección de platos preparados con ingredientes frescos, pasión y el toque especial de la casa.</p>
        </div>
    </section>

    {{-- MENU --}}
    <section class="section-padding">
        <div class="container">
            @if($categories->count() > 0)
                <div class="text-center mb-5">
                    <p class="section-eyebrow justify-content-center">Explora por categoría</p>
                    <h2 class="section-title">Nuestro menú</h2>
                    <p class="section-lead mx-auto">Elige tu favorito entre nuestras entradas, platos principales, bebidas y postres.</p>
                </div>

                {{-- Category quick filters --}}
                <div class="menu-filter d-flex flex-wrap justify-content-center mb-5" id="menuFilters">
                    <a href="#menu-all" class="nav-link active" data-filter="all">Todos</a>
                    @foreach($categories as $category)
                        <a href="#cat-{{ $category->slug }}" class="nav-link" data-filter="{{ $category->slug }}">{{ $category->name }}</a>
                    @endforeach
                </div>

                <div id="menu-all">
                    @foreach($categories as $category)
                        <div class="menu-category-block" id="cat-{{ $category->slug }}" data-category="{{ $category->slug }}">
                            <div class="menu-category-header">
                                <div>
                                    <p class="section-eyebrow mb-2">{{ $category->name }}</p>
                                    <h2>{{ $category->name }}</h2>
                                    @if($category->description)
                                        <p class="text-muted mb-0 mt-2">{{ $category->description }}</p>
                                    @endif
                                </div>
                                <span class="count">{{ $category->products->count() }} {{ $category->products->count() === 1 ? 'plato' : 'platos' }}</span>
                            </div>

                            <div class="row g-4">
                                @foreach($category->products as $product)
                                    <div class="col-md-6 col-lg-4">
                                        <article class="menu-item-card">
                                            <div class="menu-item-img">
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
                                                @if($product->is_featured)
                                                    <span class="dish-badge featured">Destacado</span>
                                                @endif
                                            </div>
                                            <div class="menu-item-body">
                                                <div class="menu-item-top">
                                                    <h3>{{ $product->name }}</h3>
                                                    <div class="menu-item-price">S/ {{ number_format($product->price, 2) }}</div>
                                                </div>
                                                <p>{{ $product->description ?: 'Delicioso plato preparado con ingredientes frescos y el toque especial de la casa.' }}</p>
                                                <div class="menu-item-meta">
                                                    <span class="availability-pill"><i class="bi bi-check2-circle me-1"></i>Disponible</span>
                                                    <span class="small text-muted">{{ $category->name }}</span>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="bg-white rounded-4 shadow-sm p-5 mx-auto" style="max-width: 640px;">
                        <i class="bi bi-journal-richtext display-3 text-gold"></i>
                        <h2 class="h3 mt-4">Nuestro menú se está actualizando</h2>
                        <p class="text-muted mb-4">Aún no hay platos disponibles en este momento. Pronto publicaremos nuestras deliciosas especialidades.</p>
                        <a href="{{ route('contact') }}" class="btn btn-gold">Contáctanos</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-banner">
        <div class="cta-bg" style="background-image: linear-gradient(rgba(20,16,13,.72), rgba(20,16,13,.72)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="container text-center">
            <p class="section-eyebrow justify-content-center" style="color: #e8c98e;">¿Tienes alguna consulta?</p>
            <h2>Estamos listos para atenderte</h2>
            <p>Si deseas más información sobre nuestros platos o servicios, no dudes en escribirnos o visitarnos.</p>
            <a href="{{ route('contact') }}" class="btn btn-gold btn-lg"><i class="bi bi-chat-dots me-2"></i>Contáctanos</a>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.menu-filter [data-filter]');
    const blocks = document.querySelectorAll('.menu-category-block[data-category]');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const filter = btn.getAttribute('data-filter');
            if (!filter) return;
            e.preventDefault();

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            blocks.forEach(function (block) {
                const match = filter === 'all' || block.getAttribute('data-category') === filter;
                block.style.display = match ? '' : 'none';
            });

            if (filter === 'all') {
                const top = document.getElementById('menu-all');
                if (top) window.scrollTo({ top: top.offsetTop - 110, behavior: 'smooth' });
            } else {
                const target = document.getElementById('cat-' + filter);
                if (target) {
                    target.style.display = '';
                    window.scrollTo({ top: target.offsetTop - 110, behavior: 'smooth' });
                }
            }
        });
    });
});
</script>
@endpush
