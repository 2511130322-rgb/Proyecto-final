@extends('layouts.app')
@section('title', 'Editar producto')
@section('page_title', 'Editar producto')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Productos</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar producto</h2>
            <p class="text-muted-soft mb-0">Actualiza la información del producto.</p>
        </div>
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.products._form', ['submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
