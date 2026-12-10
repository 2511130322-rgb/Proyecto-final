@extends('layouts.app')
@section('title', 'Mesas')
@section('page_title', 'Mesas')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <p class="section-eyebrow mb-2">Salón</p>
                        <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Mesas</h2>
                        <p class="text-muted-soft mb-0">Administra las mesas y su estado de disponibilidad.</p>
                    </div>
                    <a href="{{ route('admin.tables.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nueva mesa</a>
                </div>
            </div>
        </div>

        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Disponibles</div><div class="fs-3 fw-bold">{{ $stats['available'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Ocupadas</div><div class="fs-3 fw-bold">{{ $stats['occupied'] }}</div></div></div>

        <div class="col-12">
            <div class="admin-card p-4">
                <form method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-7">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre o ubicación">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-brand w-100" type="submit">Filtrar</button>
                        <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Mesa</th><th>Capacidad</th><th>Ubicación</th><th>Estado</th><th>Activa</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($tables as $table)
                                @php
                                    $badge = match($table->status) {
                                        'disponible' => 'success',
                                        'ocupada' => 'danger',
                                        'reservada' => 'warning',
                                        'mantenimiento' => 'secondary',
                                        default => 'light'
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $table->name }}</td>
                                    <td>{{ $table->capacity }} personas</td>
                                    <td>{{ $table->location ?: '—' }}</td>
                                    <td><span class="badge text-bg-{{ $badge }}">{{ $statuses[$table->status] ?? ucfirst($table->status) }}</span></td>
                                    <td>{!! $table->is_active ? '<span class="badge text-bg-success">Sí</span>' : '<span class="badge text-bg-secondary">No</span>' !!}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.tables.edit', $table) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('¿Eliminar esta mesa?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted-soft py-4">No se encontraron mesas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $tables->links() }}
            </div>
        </div>
    </div>
@endsection
