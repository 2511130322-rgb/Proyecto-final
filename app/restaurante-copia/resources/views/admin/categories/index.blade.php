@extends('layouts.app')

@section('title', 'Categorías')
@section('page_title', 'Categorías')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <p class="section-eyebrow mb-2">Menú</p>
                        <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Categorías</h2>
                        <p class="text-muted-soft mb-0">Organiza las categorías del menú visible en el sitio.</p>
                    </div>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nueva categoría</a>
                </div>
            </div>
        </div>

        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Activas</div><div class="fs-3 fw-bold">{{ $stats['active'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Con productos</div><div class="fs-3 fw-bold">{{ $stats['with_products'] }}</div></div></div>

        <div class="col-12">
            <div class="admin-card p-4">
                <form method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-7">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre o descripción">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todas</option>
                            <option value="active" @selected($filters['status'] === 'active')>Activas</option>
                            <option value="inactive" @selected($filters['status'] === 'inactive')>Inactivas</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-brand w-100" type="submit">Filtrar</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $category->name }}</div>
                                        <div class="small text-muted-soft">{{ $category->slug }}</div>
                                    </td>
                                    <td class="small text-muted-soft">{{ \Illuminate\Support\Str::limit((string) $category->description, 70) ?: '—' }}</td>
                                    <td><span class="badge text-bg-light border">{{ $category->products_count }}</span></td>
                                    <td>
                                        @if ($category->is_active)
                                            <span class="badge text-bg-success">Activa</span>
                                        @else
                                            <span class="badge text-bg-secondary">Inactiva</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted-soft py-4">No se encontraron categorías.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
