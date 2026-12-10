@extends('layouts.app')
@section('title','Editar pedido')
@section('page_title','Editar pedido')
@section('content')
<div class="admin-card p-4 p-lg-5">
  <div class="d-flex justify-content-between gap-3 align-items-start flex-wrap mb-4">
    <div><p class="section-eyebrow mb-2">Pedidos</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Editar pedido {{ $order->code }}</h2><p class="text-muted-soft mb-0">Actualiza los datos del pedido antes de su entrega/cierre.</p></div>
    <span class="badge text-bg-light border px-3 py-2">Estado actual: {{ \App\Http\Controllers\Admin\OrderController::statuses()[$order->status] ?? $order->status }}</span>
  </div>
  <form method="POST" action="{{ route('admin.orders.update', $order) }}">
    @method('PUT')
    @include('admin.orders._form', ['submitLabel' => 'Actualizar pedido'])
  </form>
</div>
@endsection
