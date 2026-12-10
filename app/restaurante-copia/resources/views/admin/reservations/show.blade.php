@extends('layouts.app')
@section('title','Detalle de reservación')
@section('page_title','Detalle de reservación')
@section('content')
@php
  $colors = ['pendiente' => 'warning text-dark', 'confirmada' => 'success', 'cancelada' => 'secondary', 'completada' => 'primary'];
@endphp
<div class="row g-4">
  <div class="col-12">
    <div class="admin-card p-4 p-lg-5">
      <div class="d-flex justify-content-between gap-3 align-items-start flex-wrap">
        <div>
          <p class="section-eyebrow mb-2">Reservación #{{ $reservation->id }}</p>
          <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">{{ $reservation->customer_name }}</h2>
          <p class="text-muted-soft mb-0">{{ optional($reservation->reservation_date)->format('d/m/Y') }} · {{ \Illuminate\Support\Carbon::parse($reservation->reservation_time)->format('h:i A') }} · {{ $reservation->people_count }} persona(s)</p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
          <span class="badge text-bg-{{ $colors[$reservation->status] ?? 'secondary' }} px-3 py-2">{{ $statuses[$reservation->status] ?? $reservation->status }}</span>
          <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="admin-card p-4 h-100">
      <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Datos del cliente</h3>
      <dl class="row mb-0 small">
        <dt class="col-5 text-muted-soft">Nombre</dt><dd class="col-7">{{ $reservation->customer_name }}</dd>
        <dt class="col-5 text-muted-soft">Teléfono</dt><dd class="col-7">{{ $reservation->phone }}</dd>
        <dt class="col-5 text-muted-soft">Correo</dt><dd class="col-7">{{ $reservation->email }}</dd>
        <dt class="col-5 text-muted-soft">Personas</dt><dd class="col-7">{{ $reservation->people_count }}</dd>
        <dt class="col-5 text-muted-soft">Mesa asignada</dt><dd class="col-7">{{ $reservation->table?->name ?? 'Sin asignar' }}</dd>
        <dt class="col-5 text-muted-soft">Cliente (BD)</dt><dd class="col-7">{{ $reservation->customer?->name ?? '—' }}</dd>
        <dt class="col-5 text-muted-soft">Nota</dt><dd class="col-7">{{ $reservation->notes ?: '—' }}</dd>
      </dl>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="admin-card p-4 h-100">
      <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Gestionar reservación</h3>

      @if($errors->any())
        <div class="alert alert-danger">Revisa los campos del formulario.</div>
      @endif

      <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="row g-3">
        @csrf
        @method('PATCH')

        <div class="col-md-6">
          <label class="form-label">Estado</label>
          <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach($statuses as $value => $label)
              <option value="{{ $value }}" @selected(old('status', $reservation->status) === $value)>{{ $label }}</option>
            @endforeach
          </select>
          @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Mesa asignada</label>
          <select name="restaurant_table_id" class="form-select @error('restaurant_table_id') is-invalid @enderror">
            <option value="">Sin asignar</option>
            @foreach($availableTables as $table)
              <option value="{{ $table->id }}" @selected((string) old('restaurant_table_id', $reservation->restaurant_table_id) === (string) $table->id)>
                {{ $table->name }} ({{ $table->capacity }} pers.) - {{ ucfirst($table->status) }}
              </option>
            @endforeach
          </select>
          @error('restaurant_table_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          <div class="form-text">Para confirmar, la mesa debe tener capacidad suficiente y no estar ocupada por otra reserva en el mismo horario.</div>
        </div>

        <div class="col-12">
          <label class="form-label">Notas internas / observación</label>
          <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Notas sobre la reserva">{{ old('notes', $reservation->notes) }}</textarea>
          @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex gap-2 flex-wrap">
          <button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i>Guardar cambios</button>
        </div>
      </form>

      <hr class="my-4">
      <div class="d-flex gap-2 flex-wrap">
        @if($reservation->status !== 'confirmada')
          <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="confirmada">
            <input type="hidden" name="restaurant_table_id" value="{{ old('restaurant_table_id', $reservation->restaurant_table_id) }}">
            <input type="hidden" name="notes" value="{{ old('notes', $reservation->notes) }}">
            <button class="btn btn-outline-success btn-sm">Confirmar</button>
          </form>
        @endif
        @if($reservation->status !== 'cancelada')
          <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" onsubmit="return confirm('¿Cancelar esta reservación?');">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="cancelada">
            <input type="hidden" name="restaurant_table_id" value="{{ old('restaurant_table_id', $reservation->restaurant_table_id) }}">
            <input type="hidden" name="notes" value="{{ old('notes', $reservation->notes) }}">
            <button class="btn btn-outline-danger btn-sm">Cancelar reserva</button>
          </form>
        @endif
        @if($reservation->status !== 'completada')
          <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="completada">
            <input type="hidden" name="restaurant_table_id" value="{{ old('restaurant_table_id', $reservation->restaurant_table_id) }}">
            <input type="hidden" name="notes" value="{{ old('notes', $reservation->notes) }}">
            <button class="btn btn-outline-primary btn-sm">Marcar completada</button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
