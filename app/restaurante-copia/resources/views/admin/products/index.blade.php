@extends('layouts.app')

@section('title', 'Productos')
@section('page_title', 'Productos')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <p class="section-eyebrow mb-2">Menú</p>
                        <h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Productos</h2>
                        <p class="text-muted-soft mb-0">Gestiona los productos del menú y su disponibilidad.</p>
                    </div>
                    @if ($canManage)
                        <a href="{{ route('admin.products.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nuevo producto</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Total</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Disponibles</div><div class="fs-3 fw-bold">{{ $stats['available'] }}</div></div></div>
        <div class="col-md-4"><div class="admin-card p-4"><div class="small text-muted-soft">Destacados</div><div class="fs-3 fw-bold">{{ $stats['featured'] }}</div></div></div>

        <div class="col-12">
            <div class="admin-card p-4">
                <form method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Nombre o descripción">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select name="category" class="form-select">
                            <option value="">Todas</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Disponibilidad</label>
                        <select name="status" class="form-select">
                            <option value="">Todas</option>
                            <option value="available" @selected($filters['status'] === 'available')>Disponibles</option>
                            <option value="unavailable" @selected($filters['status'] === 'unavailable')>No disponibles</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-brand w-100" type="submit">Filtrar</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Estado</th><th>Destacado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:52px;height:52px;object-fit:cover;border-radius:12px;">
                                            @else
                                                <div class="d-inline-flex align-items-center justify-content-center bg-light border rounded-3" style="width:52px;height:52px;color:#9a7b64;"><i class="bi bi-image"></i></div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $product->name }}</div>
                                                <div class="small text-muted-soft">{{ \Illuminate\Support\Str::limit((string) $product->description, 55) ?: 'Sin descripción' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category?->name ?? '—' }}</td>
                                    <td class="fw-semibold">S/ {{ number_format((float) $product->price, 2) }}</td>
                                    <td>
                                        @if ($product->is_available)
                                            <span class="badge text-bg-success">Disponible</span>
                                        @else
                                            <span class="badge text-bg-secondary">No disponible</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->is_featured)
                                            <span class="badge text-bg-warning">Sí</span>
                                        @else
                                            <span class="badge text-bg-light border">No</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($canManage)
                                            <div class="d-inline-flex gap-2">
                                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este producto?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="small text-muted-soft">Solo lectura</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted-soft py-4">No se encontraron productos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
