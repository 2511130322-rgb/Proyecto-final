@extends('layouts.app')
@section('title', 'Nuevo cliente')
@section('page_title', 'Nuevo cliente')
@section('content')
    <div class="admin-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="section-eyebrow mb-2">Clientes</p>
            <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Registrar cliente</h2>
            <p class="text-muted-soft mb-0">Guarda los datos del cliente para atención y pedidos.</p>
        </div>
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @include('admin.customers._form', ['submitLabel' => 'Guardar cliente'])
        </form>
    </div>
@endsection
