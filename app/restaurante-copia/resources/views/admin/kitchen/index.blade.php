@extends('layouts.app')
@section('title','Cocina')
@section('page_title','Cocina')
@section('content')
<div class="row g-4">
  <div class="col-12"><div class="admin-card p-4 p-lg-5"><div class="d-flex justify-content-between gap-3 align-items-start flex-wrap"><div><p class="section-eyebrow mb-2">Operación</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Cola de cocina</h2><p class="text-muted-soft mb-0">Visualiza pedidos pendientes y actualiza su estado de preparación.</p></div><div class="d-flex gap-2 flex-wrap"><span class="badge text-bg-warning">Pendientes: {{ $pending->count() }}</span><span class="badge text-bg-primary">En preparación: {{ $preparing->count() }}</span><span class="badge text-bg-info">Listos: {{ $ready->count() }}</span></div></div></div></div>

  @php $columns = [
    ['title'=>'Pendientes','items'=>$pending,'empty'=>'No hay pedidos pendientes.','icon'=>'bi-hourglass-split'],
    ['title'=>'En preparación','items'=>$preparing,'empty'=>'No hay pedidos en preparación.','icon'=>'bi-fire'],
    ['title'=>'Listos para servir','items'=>$ready,'empty'=>'No hay pedidos listos.','icon'=>'bi-check2-circle'],
  ]; @endphp

  @foreach($columns as $col)
    <div class="col-lg-4">
      <div class="admin-card p-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-3"><h3 class="h5 mb-0" style="font-family:'Playfair Display',serif;"><i class="bi {{ $col['icon'] }} me-2" style="color:var(--brand);"></i>{{ $col['title'] }}</h3><span class="badge text-bg-light border">{{ $col['items']->count() }}</span></div>
        <div class="d-grid gap-3">
          @forelse($col['items'] as $order)
            <div class="border rounded-4 p-3 bg-white">
              <div class="d-flex justify-content-between gap-2 mb-2">
                <div><div class="fw-bold">{{ $order->code }}</div><div class="small text-muted-soft">{{ $order->table?->name ?? 'Sin mesa' }} · {{ optional($order->order_date)->format('H:i') }}</div></div>
                <span class="badge text-bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statuses[$order->status] ?? $order->status }}</span>
              </div>
              <ul class="mb-3 ps-3 small">
                @foreach($order->details as $detail)
                  <li><strong>{{ $detail->quantity }}x</strong> {{ $detail->product_name }} @if($detail->notes)<span class="text-muted-soft">({{ $detail->notes }})</span>@endif</li>
                @endforeach
              </ul>
              @if($order->notes)<div class="small text-muted-soft mb-3"><i class="bi bi-chat-left-text me-1"></i>{{ $order->notes }}</div>@endif
              <div class="d-flex gap-2 flex-wrap">
                @if($order->status === 'pendiente')
                  <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="en_preparacion"><button class="btn btn-sm btn-primary">Iniciar preparación</button></form>
                @endif
                @if($order->status === 'en_preparacion')
                  <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="listo"><button class="btn btn-sm btn-info">Marcar listo</button></form>
                @endif
                @if($order->status === 'listo')
                  <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="en_preparacion"><button class="btn btn-sm btn-outline-secondary">Volver a preparación</button></form>
                @endif
                <a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
              </div>
            </div>
          @empty
            <div class="text-center text-muted-soft py-4 border rounded-4 bg-white">{{ $col['empty'] }}</div>
          @endforelse
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
