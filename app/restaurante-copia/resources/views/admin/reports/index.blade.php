@extends('layouts.app')
@section('title','Reportes')
@section('page_title','Reportes')
@section('content')
<div class="row g-4">
  <div class="col-12">
    <div class="admin-card p-4 p-lg-5">
      <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-end">
        <div>
          <p class="section-eyebrow mb-2">Administración</p>
          <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Reportes del negocio</h2>
          <p class="text-muted-soft mb-0">Indicadores reales calculados desde pedidos y pagos registrados.</p>
        </div>
        <form method="GET" class="row g-2 align-items-end">
          <div class="col-auto">
            <label class="form-label small mb-1">Desde</label>
            <input type="date" name="from" class="form-control" value="{{ $filters['from'] }}">
          </div>
          <div class="col-auto">
            <label class="form-label small mb-1">Hasta</label>
            <input type="date" name="to" class="form-control" value="{{ $filters['to'] }}">
          </div>
          <div class="col-auto d-flex gap-2">
            <button class="btn btn-brand">Filtrar</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Mes actual</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3"><div class="admin-card p-4 h-100"><div class="small text-muted-soft">Ventas pagadas</div><div class="fs-3 fw-bold">S/ {{ number_format($summary['total_sales'],2) }}</div><div class="small text-muted-soft">En el rango seleccionado</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="admin-card p-4 h-100"><div class="small text-muted-soft">Pagos registrados</div><div class="fs-3 fw-bold">{{ $summary['sales_count'] }}</div><div class="small text-muted-soft">Cobros con estado pagado</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="admin-card p-4 h-100"><div class="small text-muted-soft">Ticket promedio</div><div class="fs-3 fw-bold">S/ {{ number_format($summary['average_ticket'],2) }}</div><div class="small text-muted-soft">Venta promedio por cobro</div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="admin-card p-4 h-100"><div class="small text-muted-soft">Pedidos</div><div class="fs-3 fw-bold">{{ $summary['orders_count'] }}</div><div class="small text-muted-soft">{{ $summary['cancelled_orders'] }} cancelado(s)</div></div></div>

  <div class="col-lg-7">
    <div class="admin-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h5 mb-0" style="font-family:'Playfair Display',serif;">Ventas por día</h3>
        <span class="small text-muted-soft">Pagos pagados</span>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Fecha</th><th>Cantidad</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            @forelse($salesByDay as $row)
              <tr>
                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d/m/Y') }}</td>
                <td>{{ $row['count'] }}</td>
                <td class="text-end fw-semibold">S/ {{ number_format($row['amount'],2) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted-soft py-4">No hay ventas en el rango.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="admin-card p-4 h-100">
      <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Ventas por método</h3>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Método</th><th>Cant.</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            @forelse($salesByMethod as $row)
              <tr>
                <td>{{ $methodLabels[$row->method] ?? ucfirst($row->method) }}</td>
                <td>{{ $row->total_count }}</td>
                <td class="text-end fw-semibold">S/ {{ number_format((float)$row->total_amount,2) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted-soft py-4">Sin datos.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <hr>
      <h3 class="h6 mb-3">Pedidos por estado</h3>
      <div class="d-grid gap-2">
        @forelse($ordersByStatus as $row)
          <div class="d-flex justify-content-between align-items-center border rounded-3 px-3 py-2 bg-white">
            <span class="small">{{ $statusLabels[$row->status] ?? ucfirst(str_replace('_',' ',$row->status)) }}</span>
            <span class="badge text-bg-light border">{{ $row->total_count }}</span>
          </div>
        @empty
          <div class="text-muted-soft small">Sin pedidos en el rango.</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="admin-card p-4 h-100">
      <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Productos más vendidos</h3>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Producto</th><th>Cantidad</th><th class="text-end">Monto</th></tr></thead>
          <tbody>
            @forelse($topProducts as $row)
              <tr>
                <td class="fw-semibold">{{ $row->name }}</td>
                <td>{{ (int)$row->quantity }}</td>
                <td class="text-end">S/ {{ number_format((float)$row->amount,2) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted-soft py-4">No hay productos vendidos en el rango.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="small text-muted-soft mt-2">Excluye pedidos cancelados.</div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="admin-card p-4 h-100">
      <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Últimos cobros</h3>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Fecha</th><th>Pedido</th><th>Método</th><th class="text-end">Monto</th></tr></thead>
          <tbody>
            @forelse($recentSales as $sale)
              <tr>
                <td class="small text-muted-soft">{{ optional($sale->paid_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $sale->order?->code ?? '—' }}</td>
                <td>{{ $methodLabels[$sale->method] ?? $sale->method }}</td>
                <td class="text-end fw-semibold">S/ {{ number_format((float)$sale->amount,2) }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted-soft py-4">No hay cobros registrados en el rango.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
