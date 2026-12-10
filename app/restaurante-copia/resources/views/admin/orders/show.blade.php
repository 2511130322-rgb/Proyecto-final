@extends('layouts.app')
@section('title','Detalle de pedido')
@section('page_title','Detalle de pedido')
@section('content')
@php $role = auth()->user()?->role?->slug; $statusLabel = $statuses[$order->status] ?? $order->status; $color = $statusColors[$order->status] ?? 'secondary'; @endphp
<div class="row g-4">
  <div class="col-12"><div class="admin-card p-4 p-lg-5"><div class="d-flex justify-content-between gap-3 align-items-start flex-wrap"><div><p class="section-eyebrow mb-2">Pedido</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">{{ $order->code }}</h2><p class="text-muted-soft mb-0">Registrado el {{ optional($order->order_date)->format('d/m/Y H:i') }} por {{ $order->user?->name ?? 'Usuario' }}.</p></div><div class="d-flex gap-2 align-items-center flex-wrap"><span class="badge text-bg-{{ $color }} px-3 py-2">{{ $statusLabel }}</span>@if($canManage && !in_array($order->status,['entregado','cancelado'],true))<a href="{{ route('admin.orders.edit',$order) }}" class="btn btn-outline-secondary btn-sm">Editar</a>@endif<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a></div></div></div></div>

  <div class="col-lg-8"><div class="admin-card p-4 h-100"><h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Detalle de productos</h3><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th class="text-end">Subtotal</th></tr></thead><tbody>@foreach($order->details as $detail)<tr><td><div class="fw-semibold">{{ $detail->product_name }}</div>@if($detail->notes)<div class="small text-muted-soft">Nota: {{ $detail->notes }}</div>@endif</td><td>{{ $detail->quantity }}</td><td>S/ {{ number_format((float)$detail->unit_price,2) }}</td><td class="text-end fw-semibold">S/ {{ number_format((float)$detail->subtotal,2) }}</td></tr>@endforeach</tbody></table></div><div class="d-flex justify-content-end mt-3"><div class="border rounded-4 p-3 bg-white" style="min-width:260px;"><div class="d-flex justify-content-between mb-2"><span class="text-muted-soft">Subtotal</span><strong>S/ {{ number_format((float)$order->subtotal,2) }}</strong></div><div class="d-flex justify-content-between"><span class="fw-semibold">Total</span><strong class="fs-5" style="color:var(--brand);">S/ {{ number_format((float)$order->total,2) }}</strong></div></div></div></div></div>

  <div class="col-lg-4"><div class="admin-card p-4 h-100"><h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Información</h3><dl class="row mb-0 small"><dt class="col-5 text-muted-soft">Mesa</dt><dd class="col-7">{{ $order->table?->name ?? 'Sin mesa' }}</dd><dt class="col-5 text-muted-soft">Cliente</dt><dd class="col-7">{{ $order->customer?->name ?? 'Cliente ocasional' }}</dd><dt class="col-5 text-muted-soft">Atendido por</dt><dd class="col-7">{{ $order->user?->name ?? '—' }}</dd><dt class="col-5 text-muted-soft">Estado</dt><dd class="col-7"><span class="badge text-bg-{{ $color }}">{{ $statusLabel }}</span></dd><dt class="col-5 text-muted-soft">Notas</dt><dd class="col-7">{{ $order->notes ?: '—' }}</dd></dl>
    <hr>
    (auth()->user()?->hasAnyRole([AppSupportRoleAccess::ROLE_ADMIN,AppSupportRoleAccess::ROLE_CASHIER]) && (!->payment || ->payment->status !== 'pagado') && ->status !== 'cancelado')
      <a href="{{ route('admin.sales.create', ['order_id' => ->id]) }}" class="btn btn-brand w-100 mb-2"><i class="bi bi-cash-coin me-1"></i>Registrar pago</a>
    
    (->payment)
      <a href="{{ route('admin.sales.show', ->payment) }}" class="btn btn-outline-secondary w-100 mb-2">Ver pago</a>
    
    <h4 class="h6 mb-3">Actualizar estado</h4>
    <div class="d-grid gap-2">
      @if(in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_COOK]) && $order->status === 'pendiente')
        <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="en_preparacion"><button class="btn btn-primary w-100">Marcar en preparación</button></form>
      @endif
      @if(in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_COOK]) && $order->status === 'en_preparacion')
        <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="listo"><button class="btn btn-info w-100">Marcar como listo</button></form>
      @endif
      @if(in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_WAITER]) && $order->status === 'listo')
        <form method="POST" action="{{ route('admin.orders.status',$order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="entregado"><button class="btn btn-success w-100">Marcar entregado</button></form>
      @endif
      @if(in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_WAITER]) && $order->status === 'pendiente')
        <form method="POST" action="{{ route('admin.orders.status',$order) }}" onsubmit="return confirm('¿Cancelar este pedido?');">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelado"><button class="btn btn-outline-danger w-100">Cancelar pedido</button></form>
      @endif
      @if(!(
        (in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_COOK]) && in_array($order->status,['pendiente','en_preparacion'],true)) ||
        (in_array($role,[\App\Support\RoleAccess::ROLE_ADMIN,\App\Support\RoleAccess::ROLE_WAITER]) && in_array($order->status,['pendiente','listo'],true))
      ))
        <div class="small text-muted-soft">No hay cambios de estado disponibles para tu rol en este momento.</div>
      @endif
    </div>
    @if($canManage && $order->status !== 'entregado')
      <hr>
      <form method="POST" action="{{ route('admin.orders.destroy',$order) }}" onsubmit="return confirm('¿Eliminar este pedido?');">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger w-100">Eliminar pedido</button></form>
    @endif
  </div></div>
</div>
@endsection
