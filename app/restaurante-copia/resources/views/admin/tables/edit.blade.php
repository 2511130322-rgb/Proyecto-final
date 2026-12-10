@extends('layouts.app')
@section('title', 'Editar mesa')
@section('page_title', 'Editar mesa')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Mesas</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar mesa</h2>
            <p class="text-muted-soft mb-0">Actualiza los datos y estado de la mesa.</p>
        </div>
        <form method="POST" action="{{ route('admin.tables.update', $table) }}">
            @method('PUT')
            @include('admin.tables._form', ['submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
