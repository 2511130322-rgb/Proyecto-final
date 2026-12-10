@extends('layouts.app')
@section('title','Nuevo pedido')
@section('page_title','Nuevo pedido')
@section('content')
<div class="admin-card p-4 p-lg-5">
  <div class="mb-4"><p class="section-eyebrow mb-2">Pedidos</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Crear pedido</h2><p class="text-muted-soft mb-0">Registra un nuevo pedido con sus productos y mesa.</p></div>
  <form method="POST" action="{{ route('admin.orders.store') }}">
    @include('admin.orders._form', ['submitLabel' => 'Guardar pedido'])
  </form>
</div>
@endsection
