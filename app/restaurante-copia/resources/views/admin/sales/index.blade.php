@extends('layouts.app')
@section('title','Ventas / Pagos')
@section('page_title','Ventas / Pagos')
@section('content')
<div class="row g-4">
  <div class="col-12"><div class="admin-card p-4 p-lg-5"><div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center"><div><p class="section-eyebrow mb-2">Caja</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Ventas y pagos</h2><p class="text-muted-soft mb-0">Registra cobros de pedidos y consulta el historial de pagos.</p></div><a href="{{ route('admin.sales.create') }}" class="btn btn-brand"><i class="bi bi-cash-coin me-1"></i>Registrar pago</a></div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Ventas de hoy</div><div class="fs-3 fw-bold">S/ {{ number_format($stats['today_amount'],2) }}</div><div class="small text-muted-soft">{{ $stats['today_count'] }} pago(s)</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Ventas del mes</div><div class="fs-3 fw-bold">S/ {{ number_format($stats['month_amount'],2) }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Pagos registrados</div><div class="fs-3 fw-bold">{{ $stats['total_count'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Filtro fecha</div><div class="fs-5 fw-bold">{{ $filters['date'] ?: 'Todas' }}</div></div></div>

  <div class="col-12"><div class="admin-card p-4">
    <form method="GET" class="row g-3 align-items-end mb-4">
      <div class="col-md-4"><label class="form-label">Buscar</label><input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Pedido, cliente o referencia"></div>
      <div class="col-md-2"><label class="form-label">Método</label><select name="method" class="form-select"><option value="">Todos</option>@foreach($methods as $value=>$label)<option value="{{ $value }}" @selected($filters['method']===$value)>{{ $label }}</option>@endforeach</select></div>
      <div class="col-md-2"><label class="form-label">Estado</label><select name="status" class="form-select"><option value="">Todos</option>@foreach($statuses as $value=>$label)<option value="{{ $value }}" @selected($filters['status']===$value)>{{ $label }}</option>@endforeach</select></div>
      <div class="col-md-2"><label class="form-label">Fecha</label><input type="date" name="date" class="form-control" value="{{ $filters['date'] }}"></div>
      <div class="col-md-2 d-flex gap-2"><button class="btn btn-brand w-100">Filtrar</button><a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Limpiar</a></div>
    </form>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Fecha</th><th>Pedido</th><th>Cliente</th><th>Método</th><th>Estado</th><th>Cajero</th><th class="text-end">Total</th><th class="text-end">Acciones</th></tr></thead><tbody>
      @forelse($payments as $payment)
        <tr>
          <td class="small text-muted-soft">{{ optional($payment->paid_at)->format('d/m/Y H:i') }}</td>
          <td class="fw-semibold">{{ $payment->order?->code ?? '—' }}</td>
          <td>{{ $payment->order?->customer?->name ?? 'Mostrador' }}</td>
          <td>{{ $methods[$payment->method] ?? $payment->method }}</td>
          <td><span class="badge text-bg-{{ $payment->status === 'pagado' ? 'success' : 'secondary' }}">{{ $statuses[$payment->status] ?? $payment->status }}</span></td>
          <td>{{ $payment->cashier?->name ?? '—' }}</td>
          <td class="text-end fw-semibold">S/ {{ number_format((float)$payment->amount,2) }}</td>
          <td class="text-end"><a href="{{ route('admin.sales.show',$payment) }}" class="btn btn-sm btn-outline-secondary">Ver</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted-soft py-4">No se encontraron pagos.</td></tr>
      @endforelse
    </tbody></table></div>
    {{ $payments->links() }}
  </div></div>
</div>
@endsection
