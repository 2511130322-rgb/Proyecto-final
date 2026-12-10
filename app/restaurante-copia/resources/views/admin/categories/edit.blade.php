@extends('layouts.app')
@section('title', 'Editar categoría')
@section('page_title', 'Editar categoría')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Categorías</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar categoría</h2>
            <p class="text-muted-soft mb-0">Actualiza la información de la categoría.</p>
        </div>
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @method('PUT')
            @include('admin.categories._form', ['submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
