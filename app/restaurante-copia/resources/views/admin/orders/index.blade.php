@extends('layouts.app')
@section('title','Pedidos')
@section('page_title','Pedidos')
@section('content')
<div class="row g-4">
  <div class="col-12"><div class="admin-card p-4 p-lg-5"><div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center"><div><p class="section-eyebrow mb-2">Operación</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Pedidos</h2><p class="text-muted-soft mb-0">Registra y da seguimiento a los pedidos del restaurante.</p></div>@if($canCreate)<a href="{{ route('admin.orders.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nuevo pedido</a>@endif</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Pendientes</div><div class="fs-3 fw-bold">{{ $stats['pending'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">En preparación</div><div class="fs-3 fw-bold">{{ $stats['preparing'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Listos</div><div class="fs-3 fw-bold">{{ $stats['ready'] }}</div></div></div>
  <div class="col-12"><div class="admin-card p-4">
    <form method="GET" class="row g-3 align-items-end mb-4"><div class="col-md-6"><label class="form-label">Buscar</label><input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Código, cliente o mesa"></div><div class="col-md-3"><label class="form-label">Estado</label><select name="status" class="form-select"><option value="">Todos</option>@foreach($statuses as $value=>$label)<option value="{{ $value }}" @selected($filters['status']===$value)>{{ $label }}</option>@endforeach</select></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-brand w-100">Filtrar</button><a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Limpiar</a></div></form>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Código</th><th>Fecha</th><th>Mesa</th><th>Cliente</th><th>Mesero</th><th>Items</th><th>Estado</th><th class="text-end">Total</th><th class="text-end">Acciones</th></tr></thead><tbody>
      @forelse($orders as $order)
        <tr>
          <td class="fw-semibold">{{ $order->code }}</td>
          <td class="small text-muted-soft">{{ optional($order->order_date)->format('d/m/Y H:i') }}</td>
          <td>{{ $order->table?->name ?? 'Sin mesa' }}</td>
          <td>{{ $order->customer?->name ?? 'Mostrador' }}</td>
          <td>{{ $order->user?->name ?? '—' }}</td>
          <td><span class="badge text-bg-light border">{{ $order->details_count }}</span></td>
          <td><span class="badge text-bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statuses[$order->status] ?? $order->status }}</span></td>
          <td class="text-end fw-semibold">S/ {{ number_format((float)$order->total,2) }}</td>
          <td class="text-end"><div class="d-inline-flex gap-2"><a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm btn-outline-secondary">Ver</a>@if($canCreate && !in_array($order->status,['entregado','cancelado'],true))<a href="{{ route('admin.orders.edit',$order) }}" class="btn btn-sm btn-outline-primary">Editar</a>@endif</div></td>
        </tr>
      @empty
        <tr><td colspan="9" class="text-center text-muted-soft py-4">No se encontraron pedidos.</td></tr>
      @endforelse
    </tbody></table></div>
    {{ $orders->links() }}
  </div></div>
</div>
@endsection
