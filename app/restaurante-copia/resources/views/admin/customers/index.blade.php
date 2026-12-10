@extends('layouts.app')
@section('title', 'Clientes')
@section('page_title', 'Clientes')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <p class="section-eyebrow mb-2">Atención</p>
                        <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Clientes</h2>
                        <p class="text-muted-soft mb-0">Registra y consulta clientes para futuros pedidos y ventas.</p>
                    </div>
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nuevo cliente</a>
                </div>
            </div>
        </div>

        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Con pedidos</div><div class="fs-3 fw-bold">{{ $stats['with_orders'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Nuevos (30 días)</div><div class="fs-3 fw-bold">{{ $stats['recent'] }}</div></div></div>

        <div class="col-12">
            <div class="admin-card p-4">
                <form method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-10">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre, teléfono o correo">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-brand w-100" type="submit">Buscar</button>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Nombre</th><th>Contacto</th><th>Dirección</th><th>Pedidos</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($customers as $customer)
                                <tr>
                                    <td class="fw-semibold">{{ $customer->name }}</td>
                                    <td class="small">
                                        <div>{{ $customer->phone ?: '—' }}</div>
                                        <div class="text-muted-soft">{{ $customer->email ?: 'Sin correo' }}</div>
                                    </td>
                                    <td class="small text-muted-soft">{{ \Illuminate\Support\Str::limit((string) $customer->address, 45) ?: '—' }}</td>
                                    <td><span class="badge text-bg-light border">{{ $customer->orders_count }}</span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('¿Eliminar este cliente?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted-soft py-4">No se encontraron clientes.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $customers->links() }}
            </div>
        </div>
    </div>
@endsection
