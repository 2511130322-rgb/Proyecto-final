@extends('layouts.app')
@section('title','Detalle de venta')
@section('page_title','Detalle de venta')
@section('content')
<div class="row g-4">
  <div class="col-12"><div class="admin-card p-4 p-lg-5"><div class="d-flex justify-content-between gap-3 align-items-start flex-wrap"><div><p class="section-eyebrow mb-2">Venta / pago</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Pago #{{ $payment->id }} @if($payment->order) · {{ $payment->order->code }} @endif</h2><p class="text-muted-soft mb-0">Registrado el {{ optional($payment->paid_at)->format('d/m/Y H:i') }} por {{ $payment->cashier?->name ?? '—' }}.</p></div><div class="d-flex gap-2 flex-wrap"><span class="badge text-bg-{{ $payment->status === 'pagado' ? 'success' : 'secondary' }} px-3 py-2">{{ $statuses[$payment->status] ?? $payment->status }}</span><a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>@if($payment->order)<a href="{{ route('admin.orders.show',$payment->order) }}" class="btn btn-outline-secondary btn-sm">Ver pedido</a>@endif</div></div></div></div>

  <div class="col-lg-7"><div class="admin-card p-4 h-100">
    <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Detalle del pedido cobrado</h3>
    @if($payment->order)
      <div class="small text-muted-soft mb-3">Mesa: {{ $payment->order->table?->name ?? 'Sin mesa' }} · Cliente: {{ $payment->order->customer?->name ?? 'Mostrador' }} · Atendido por: {{ $payment->order->user?->name ?? '—' }}</div>
      <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Producto</th><th>Cant.</th><th>Precio</th><th class="text-end">Subtotal</th></tr></thead><tbody>
        @foreach($payment->order->details as $detail)
          <tr><td>{{ $detail->product_name }}</td><td>{{ $detail->quantity }}</td><td>S/ {{ number_format((float)$detail->unit_price,2) }}</td><td class="text-end">S/ {{ number_format((float)$detail->subtotal,2) }}</td></tr>
        @endforeach
      </tbody></table></div>
    @else
      <p class="text-muted-soft mb-0">El pedido asociado no está disponible.</p>
    @endif
  </div></div>

  <div class="col-lg-5"><div class="admin-card p-4 h-100">
    <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Resumen de pago</h3>
    <dl class="row mb-0">
      <dt class="col-6 text-muted-soft">Método</dt><dd class="col-6">{{ $methods[$payment->method] ?? $payment->method }}</dd>
      <dt class="col-6 text-muted-soft">Estado</dt><dd class="col-6">{{ $statuses[$payment->status] ?? $payment->status }}</dd>
      <dt class="col-6 text-muted-soft">Total cobrado</dt><dd class="col-6 fw-semibold">S/ {{ number_format((float)$payment->amount,2) }}</dd>
      <dt class="col-6 text-muted-soft">Monto recibido</dt><dd class="col-6">S/ {{ number_format((float)($payment->received_amount ?? $payment->amount),2) }}</dd>
      <dt class="col-6 text-muted-soft">Cambio</dt><dd class="col-6">S/ {{ number_format((float)$payment->change_amount,2) }}</dd>
      <dt class="col-6 text-muted-soft">Referencia</dt><dd class="col-6">{{ $payment->reference ?: '—' }}</dd>
      <dt class="col-6 text-muted-soft">Notas</dt><dd class="col-6">{{ $payment->notes ?: '—' }}</dd>
    </dl>
    @if(auth()->user()?->isAdmin() && $payment->status === 'pagado')
      <hr>
      <form method="POST" action="{{ route('admin.sales.void',$payment) }}" onsubmit="return confirm('¿Anular este pago? Esta acción quedará registrada.');">
        @csrf @method('PATCH')
        <button class="btn btn-outline-danger w-100">Anular pago</button>
      </form>
    @endif
  </div></div>
</div>
@endsection
