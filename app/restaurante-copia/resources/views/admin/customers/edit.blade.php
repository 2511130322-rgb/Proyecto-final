@extends('layouts.app')
@section('title', 'Editar cliente')
@section('page_title', 'Editar cliente')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Clientes</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar cliente</h2>
            <p class="text-muted-soft mb-0">Actualiza los datos del cliente.</p>
        </div>
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
            @method('PUT')
            @include('admin.customers._form', ['submitLabel' => 'Guardar cambios'])
        </form>
    </div>
@endsection
