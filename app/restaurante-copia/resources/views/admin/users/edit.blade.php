@extends('layouts.app')

@section('title', 'Editar usuario')
@section('page_title', 'Editar usuario')

@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Usuarios</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar usuario</h2>
            <p class="text-muted-soft mb-0">Actualiza los datos de acceso y el rol del usuario.</p>
        </div>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @method('PUT')
            @include('admin.users._form', ['submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
