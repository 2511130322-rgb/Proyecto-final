@extends('layouts.app')
@section('title', 'Nueva categoría')
@section('page_title', 'Nueva categoría')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Categorías</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Crear categoría</h2>
            <p class="text-muted-soft mb-0">Crea una categoría para organizar el menú.</p>
        </div>
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @include('admin.categories._form', ['submitLabel' => 'Crear categoría'])
        </form>
    </div>
@endsection
