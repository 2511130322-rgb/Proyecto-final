@extends('layouts.app')
@section('title', 'Nuevo producto')
@section('page_title', 'Nuevo producto')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Productos</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Crear producto</h2>
            <p class="text-muted-soft mb-0">Registra un producto para el menú.</p>
        </div>
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @include('admin.products._form', ['submitLabel' => 'Crear producto'])
        </form>
    </div>
@endsection
