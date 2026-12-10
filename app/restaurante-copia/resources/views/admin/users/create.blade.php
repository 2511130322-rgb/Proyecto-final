@extends('layouts.app')

@section('title', 'Nuevo usuario')
@section('page_title', 'Nuevo usuario')

@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Usuarios</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Crear usuario</h2>
            <p class="text-muted-soft mb-0">Registra una cuenta interna y asigna su rol.</p>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form', ['submitLabel' => 'Crear usuario'])
        </form>
    </div>
@endsection
