@extends('layouts.app')

@section('title', 'Usuarios')
@section('page_title', 'Usuarios')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <p class="section-eyebrow mb-2">Gestión interna</p>
                        <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Usuarios del sistema</h2>
                        <p class="text-muted-soft mb-0">Administra cuentas del personal, roles y estado de acceso.</p>
                    </div>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nuevo usuario</a>
                </div>
            </div>
        </div>

        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Activos</div><div class="fs-3 fw-bold">{{ $stats['active'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Administradores</div><div class="fs-3 fw-bold">{{ $stats['admins'] }}</div></div></div>

        <div class="col-12">
            <div class="admin-card p-4">
                <form method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-5">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre, correo o teléfono">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Rol</label>
                        <select name="role" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->slug }}" @selected($filters['role'] === $role->slug)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todos</option>
                            <option value="active" @selected($filters['status'] === 'active')>Activos</option>
                            <option value="inactive" @selected($filters['status'] === 'inactive')>Inactivos</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-brand w-100" type="submit">Filtrar</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($users as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone ?: '—' }}</td>
                                    <td><span class="badge text-bg-light border">{{ $item->role?->name ?? 'Sin rol' }}</span></td>
                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge text-bg-success">Activo</span>
                                        @else
                                            <span class="badge text-bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted-soft py-4">No se encontraron usuarios.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
