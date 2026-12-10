@extends('layouts.app')
@section('title','Reservaciones')
@section('page_title','Reservaciones')
@section('content')
<div class="row g-4">
  <div class="col-12">
    <div class="admin-card p-4 p-lg-5">
      <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
        <div>
          <p class="section-eyebrow mb-2">Atención al cliente</p>
          <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Reservaciones de mesas</h2>
          <p class="text-muted-soft mb-0">Revisa solicitudes, confirma disponibilidad y gestiona el estado de las reservas.</p>
        </div>
        <a href="{{ route('home') }}#reservar" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Ver formulario público</a>
      </div>
    </div>
  </div>

  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Pendientes</div><div class="fs-3 fw-bold">{{ $stats['pending'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Confirmadas</div><div class="fs-3 fw-bold">{{ $stats['confirmed'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Activas hoy</div><div class="fs-3 fw-bold">{{ $stats['today'] }}</div></div></div>
  <div class="col-md-3"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>

  <div class="col-12">
    <div class="admin-card p-4">
      <form method="GET" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
          <label class="form-label">Buscar</label>
          <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre, correo o teléfono">
        </div>
        <div class="col-md-3">
          <label class="form-label">Estado</label>
          <select name="status" class="form-select">
            <option value="">Todos</option>
            @foreach($statuses as $value => $label)
              <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Fecha</label>
          <input type="date" name="date" class="form-control" value="{{ $filters['date'] }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button class="btn btn-brand w-100">Filtrar</button>
          <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Fecha / hora</th>
              <th>Cliente</th>
              <th>Contacto</th>
              <th>Personas</th>
              <th>Mesa</th>
              <th>Estado</th>
              <th class="text-end">Acción</th>
            </tr>
          </thead>
          <tbody>
            @forelse($reservations as $reservation)
              @php
                $colors = ['pendiente' => 'warning text-dark', 'confirmada' => 'success', 'cancelada' => 'secondary', 'completada' => 'primary'];
              @endphp
              <tr>
                <td>
                  <div class="fw-semibold">{{ optional($reservation->reservation_date)->format('d/m/Y') }}</div>
                  <div class="small text-muted-soft">{{ \Illuminate\Support\Carbon::parse($reservation->reservation_time)->format('h:i A') }}</div>
                </td>
                <td class="fw-semibold">{{ $reservation->customer_name }}</td>
                <td>
                  <div class="small">{{ $reservation->phone }}</div>
                  <div class="small text-muted-soft">{{ $reservation->email }}</div>
                </td>
                <td>{{ $reservation->people_count }}</td>
                <td>{{ $reservation->table?->name ?? 'Sin asignar' }}</td>
                <td><span class="badge text-bg-{{ $colors[$reservation->status] ?? 'secondary' }}">{{ $statuses[$reservation->status] ?? $reservation->status }}</span></td>
                <td class="text-end"><a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-sm btn-outline-secondary">Ver / gestionar</a></td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted-soft py-4">No se encontraron reservaciones.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $reservations->links() }}
    </div>
  </div>
</div>
@endsection
