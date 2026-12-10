@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', $panel['title'])

@section('content')
    @php
        $statusLabels = [
            'pendiente' => ['label' => 'Pendiente', 'class' => 'warning text-dark'],
            'en_preparacion' => ['label' => 'En preparación', 'class' => 'primary'],
            'listo' => ['label' => 'Listo', 'class' => 'info text-dark'],
            'entregado' => ['label' => 'Entregado', 'class' => 'success'],
            'cancelado' => ['label' => 'Cancelado', 'class' => 'danger'],
            'pagado' => ['label' => 'Pagado', 'class' => 'success'],
        ];
        $isAdmin = $user->role?->slug === \App\Support\RoleAccess::ROLE_ADMIN;
        $isCook = $user->role?->slug === \App\Support\RoleAccess::ROLE_COOK;
    @endphp

    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                    <div>
                        <p class="section-eyebrow mb-2">Bienvenido</p>
                        <h2 class="h3 mb-2" style="font-family:'Playfair Display',serif;">Hola, {{ $user->name }}</h2>
                        <p class="text-muted-soft mb-0" style="max-width: 760px;">{{ $panel['description'] }}</p>
                    </div>
                    <div class="text-lg-end">
                        <div class="small text-muted-soft">Rol activo</div>
                        <div class="fw-bold fs-5" style="color: var(--brand);">{{ $user->role?->name ?? 'Sin rol' }}</div>
                        <div class="small text-muted-soft">{{ $user->email }}</div>
                        <div class="small text-muted-soft mt-2"><i class="bi bi-calendar3 me-1"></i>{{ now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($metrics as $metric)
            <div class="col-sm-6 col-xl-3">
                <div class="admin-card p-4 h-100">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <span class="stat-icon"><i class="bi {{ $metric['icon'] }}"></i></span>
                    </div>
                    <div class="text-muted-soft small">{{ $metric['label'] }}</div>
                    <div class="fs-3 fw-bold lh-sm mb-2">{{ $metric['value'] }}</div>
                    <div class="small text-muted-soft">{{ $metric['hint'] }}</div>
                </div>
            </div>
        @endforeach

        <div class="col-lg-8">
            <div class="admin-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4">
                    <div>
                        <p class="section-eyebrow mb-2">Accesos rápidos</p>
                        <h3 class="h5 mb-1" style="font-family:'Playfair Display',serif;">Módulos disponibles para tu rol</h3>
                        <p class="text-muted-soft mb-0 small">Accesos directos a los módulos permitidos por permisos.</p>
                    </div>
                </div>

                <div class="row g-3">
                    @forelse ($quickLinks as $link)
                        <div class="col-md-6">
                            <a href="{{ route($link['route']) }}" class="module-card p-4 d-block text-decoration-none text-reset h-100">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="stat-icon"><i class="bi {{ $link['icon'] }}"></i></span>
                                    <div>
                                        <div class="fw-bold mb-1">{{ $link['label'] }}</div>
                                        <div class="small text-muted-soft mb-2">{{ $link['description'] }}</div>
                                        <span class="small fw-semibold" style="color:var(--brand);">Abrir <i class="bi bi-arrow-right ms-1"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border mb-0">No hay módulos asignados para este rol.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <p class="section-eyebrow mb-2">Resumen operativo</p>
                <h3 class="h5 mb-3" style="font-family:'Playfair Display',serif;">Notas del panel</h3>
                <ul class="list-unstyled mb-0 d-grid gap-3">
                    @foreach ($operationalNotes as $note)
                        <li class="d-flex gap-2">
                            <i class="bi bi-check2-circle text-success mt-1"></i>
                            <span class="small text-muted-soft">{{ $note }}</span>
                        </li>
                    @endforeach
                </ul>

                <hr class="my-4">

                <div class="small text-muted-soft mb-2">Sesión</div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge text-bg-success-subtle text-success border border-success-subtle">Activa</span>
                    <span class="badge text-bg-light border">{{ $user->role?->name ?? 'Sin rol' }}</span>
                </div>
                <div class="small text-muted-soft">Acceso controlado por autenticación y permisos por rol.</div>
            </div>
        </div>

        @if (!empty($tableStatusSummary))
            <div class="col-12">
                <div class="admin-card p-4">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                        <div>
                            <p class="section-eyebrow mb-2">Salón</p>
                            <h3 class="h5 mb-0" style="font-family:'Playfair Display',serif;">Estado de mesas</h3>
                        </div>
                        <span class="small text-muted-soft">Datos reales de mesas registradas</span>
                    </div>
                    <div class="row g-3">
                        @foreach ($tableStatusSummary as $item)
                            <div class="col-6 col-lg-3">
                                <div class="module-card p-3 p-lg-4">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div>
                                            <div class="small text-muted-soft">{{ $item['label'] }}</div>
                                            <div class="fs-4 fw-bold">{{ $item['count'] }}</div>
                                        </div>
                                        <span class="badge text-bg-{{ $item['class'] }} rounded-pill px-3">{{ $item['count'] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="{{ $isAdmin ? 'col-lg-7' : 'col-12' }}">
            <div class="admin-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                    <div>
                        <p class="section-eyebrow mb-2">Operación</p>
                        <h3 class="h5 mb-0" style="font-family:'Playfair Display',serif;">
                            {{ $isCook ? 'Cola de cocina' : 'Pedidos recientes' }}
                        </h3>
                    </div>
                    @module('orders')
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Ver módulo</a>
                    @endmodule
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Fecha</th>
                                <th>Mesa</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                @php
                                    $status = $statusLabels[$order->status] ?? ['label' => ucfirst(str_replace('_', ' ', (string) $order->status)), 'class' => 'secondary'];
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $order->code ?: ('#' . $order->id) }}</td>
                                    <td class="small text-muted-soft">{{ optional($order->order_date)->format('d/m/Y H:i') ?? $order->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->table?->name ?? 'Sin mesa' }}</td>
                                    <td><span class="badge text-bg-{{ $status['class'] }}">{{ $status['label'] }}</span></td>
                                    <td class="text-end fw-semibold">S/ {{ number_format((float) $order->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-muted-soft">
                                        <i class="bi bi-inbox me-1"></i>No hay pedidos registrados para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($isAdmin)
            <div class="col-lg-5">
                <div class="admin-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                        <div>
                            <p class="section-eyebrow mb-2">Sitio web</p>
                            <h3 class="h5 mb-0" style="font-family:'Playfair Display',serif;">Mensajes recientes</h3>
                        </div>
                        <span class="badge text-bg-light border">{{ $recentMessages->where('is_read', false)->count() }} sin leer</span>
                    </div>

                    <div class="d-grid gap-3">
                        @forelse ($recentMessages as $message)
                            <div class="p-3 rounded-4 border bg-white">
                                <div class="d-flex justify-content-between gap-2 mb-1">
                                    <div class="fw-semibold">{{ $message->name }}</div>
                                    <span class="small text-muted-soft">{{ $message->created_at?->format('d/m/Y') }}</span>
                                </div>
                                <div class="small text-muted-soft mb-2">{{ $message->subject ?: 'Sin asunto' }}</div>
                                <div class="small mb-2" style="color:#5b4a40;">{{ \Illuminate\Support\Str::limit((string) $message->message, 90) }}</div>
                                <span class="badge {{ $message->is_read ? 'text-bg-light border' : 'text-bg-warning' }}">
                                    {{ $message->is_read ? 'Leído' : 'Nuevo' }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center text-muted-soft py-4 border rounded-4 bg-white">
                                <i class="bi bi-chat-square-dots me-1"></i>No hay mensajes de contacto.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
