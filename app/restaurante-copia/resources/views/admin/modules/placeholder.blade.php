@extends('layouts.app')

@section('title', $module['label'])
@section('page_title', $module['label'])

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-start">
                    <div>
                        <p class="section-eyebrow mb-2">Módulo del sistema</p>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="stat-icon" style="width:56px;height:56px;font-size:1.35rem;"><i class="bi {{ $module['icon'] }}"></i></span>
                            <div>
                                <h2 class="h3 mb-1" style="font-family:'Playfair Display',serif;">{{ $module['label'] }}</h2>
                                <p class="text-muted-soft mb-0">{{ $module['description'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <span class="badge text-bg-light border px-3 py-2">{{ $module['stage'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="admin-card p-4 h-100">
                <p class="section-eyebrow mb-2">Estado</p>
                <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Acceso configurado para tu rol</h3>
                <p class="text-muted-soft">Este módulo ya forma parte de la estructura de navegación y control de permisos del sistema. Su funcionalidad operativa se implementará en la etapa indicada.</p>

                <div class="alert alert-warning border-0 mb-0" style="background:#fff6df;">
                    <div class="fw-semibold mb-1"><i class="bi bi-cone-striped me-2"></i>Módulo en construcción</div>
                    <div class="small">No se muestran datos falsos ni acciones simuladas. La implementación real se habilitará en {{ $module['stage'] }}.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card p-4 h-100">
                <p class="section-eyebrow mb-2">Permisos</p>
                <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Roles con acceso</h3>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($module['roles'] as $role)
                        <span class="badge rounded-pill {{ $user->role?->slug === $role ? 'text-bg-success' : 'text-bg-light border' }}">
                            {{ \App\Support\RoleAccess::roleLabel($role) }}
                        </span>
                    @endforeach
                </div>

                <div class="small text-muted-soft mb-2">Tu rol actual</div>
                <div class="fw-semibold">{{ $user->role?->name ?? 'Sin rol' }}</div>
                <div class="small text-muted-soft">{{ $user->email }}</div>

                <hr>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver al dashboard
                </a>
            </div>
        </div>
    </div>
@endsection
