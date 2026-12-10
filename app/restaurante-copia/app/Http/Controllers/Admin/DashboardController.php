<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Support\RoleAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('role');
        $roleSlug = $user->role?->slug;

        return view('admin.dashboard', [
            'user' => $user,
            'panel' => $this->panelForRole($roleSlug),
            'metrics' => $this->metricsForRole($roleSlug),
            'quickLinks' => $this->quickLinksForRole($roleSlug),
            'recentOrders' => $this->recentOrdersForRole($roleSlug, $user->id),
            'recentMessages' => $this->recentMessagesForRole($roleSlug),
            'tableStatusSummary' => $this->tableStatusSummaryForRole($roleSlug),
            'operationalNotes' => $this->operationalNotesForRole($roleSlug),
        ]);
    }

    /**
     * @return array{title:string,description:string}
     */
    private function panelForRole(?string $roleSlug): array
    {
        return match ($roleSlug) {
            RoleAccess::ROLE_ADMIN => [
                'title' => 'Panel de administración',
                'description' => 'Supervisa la operación del restaurante, el estado del catálogo y la actividad reciente del sistema.',
            ],
            RoleAccess::ROLE_CASHIER => [
                'title' => 'Panel de caja',
                'description' => 'Consulta el estado de pedidos y ventas, y accede rápidamente a los módulos habilitados para caja.',
            ],
            RoleAccess::ROLE_WAITER => [
                'title' => 'Panel de mesero',
                'description' => 'Revisa mesas, pedidos y accesos rápidos para la atención en salón.',
            ],
            RoleAccess::ROLE_COOK => [
                'title' => 'Panel de cocina',
                'description' => 'Monitorea la cola de preparación y el estado actual de los pedidos enviados a cocina.',
            ],
            default => [
                'title' => 'Panel interno',
                'description' => 'Tu sesión está activa.',
            ],
        };
    }

    /**
     * @return array<int, array{label:string,value:string|int,icon:string,hint:string}>
     */
    private function metricsForRole(?string $roleSlug): array
    {
        $today = now()->toDateString();

        return match ($roleSlug) {
            RoleAccess::ROLE_ADMIN => [
                ['label' => 'Usuarios activos', 'value' => User::query()->where('is_active', true)->count(), 'icon' => 'bi-people', 'hint' => 'Personal con acceso habilitado.'],
                ['label' => 'Productos disponibles', 'value' => Product::query()->where('is_available', true)->count(), 'icon' => 'bi-egg-fried', 'hint' => 'Productos activos para operación.'],
                ['label' => 'Categorías activas', 'value' => Category::query()->where('is_active', true)->count(), 'icon' => 'bi-tags', 'hint' => 'Categorías visibles en el menú.'],
                ['label' => 'Mesas disponibles', 'value' => RestaurantTable::query()->where('is_active', true)->where('status', 'disponible')->count(), 'icon' => 'bi-grid-3x3-gap', 'hint' => 'Mesas listas para asignar.'],
                ['label' => 'Pedidos de hoy', 'value' => Order::query()->whereDate('order_date', $today)->count(), 'icon' => 'bi-receipt', 'hint' => 'Pedidos registrados hoy.'],
                ['label' => 'Mensajes sin leer', 'value' => ContactMessage::query()->where('is_read', false)->count(), 'icon' => 'bi-chat-dots', 'hint' => 'Consultas pendientes desde la web.'],
            ],
            RoleAccess::ROLE_CASHIER => [
                ['label' => 'Pedidos de hoy', 'value' => Order::query()->whereDate('order_date', $today)->count(), 'icon' => 'bi-receipt', 'hint' => 'Pedidos registrados hoy.'],
                ['label' => 'Pendientes de cobro', 'value' => Order::query()->whereIn('status', ['entregado', 'listo'])->whereDoesntHave('payment', fn ($q) => $q->where('status', 'pagado'))->count(), 'icon' => 'bi-cash-coin', 'hint' => 'Pedidos listos/entregados sin pago registrado.'],
                ['label' => 'Ventas pagadas hoy', 'value' => 'S/ '.number_format((float) Payment::query()->where('status', 'pagado')->whereDate('paid_at', $today)->sum('amount'), 2), 'icon' => 'bi-graph-up-arrow', 'hint' => 'Total cobrado en el día.'],
                ['label' => 'Productos disponibles', 'value' => Product::query()->where('is_available', true)->count(), 'icon' => 'bi-egg-fried', 'hint' => 'Productos activos para venta.'],
            ],
            RoleAccess::ROLE_WAITER => [
                ['label' => 'Mesas disponibles', 'value' => RestaurantTable::query()->where('is_active', true)->where('status', 'disponible')->count(), 'icon' => 'bi-grid-3x3-gap', 'hint' => 'Mesas listas para recibir clientes.'],
                ['label' => 'Mesas ocupadas', 'value' => RestaurantTable::query()->where('is_active', true)->where('status', 'ocupada')->count(), 'icon' => 'bi-people-fill', 'hint' => 'Mesas en atención.'],
                ['label' => 'Pedidos activos', 'value' => Order::query()->whereIn('status', ['pendiente', 'en_preparacion', 'listo'])->count(), 'icon' => 'bi-receipt', 'hint' => 'Pedidos en curso.'],
                ['label' => 'Pedidos de hoy', 'value' => Order::query()->whereDate('order_date', $today)->count(), 'icon' => 'bi-calendar-check', 'hint' => 'Pedidos registrados hoy.'],
            ],
            RoleAccess::ROLE_COOK => [
                ['label' => 'Pendientes', 'value' => Order::query()->where('status', 'pendiente')->count(), 'icon' => 'bi-hourglass-split', 'hint' => 'Pedidos esperando preparación.'],
                ['label' => 'En preparación', 'value' => Order::query()->where('status', 'en_preparacion')->count(), 'icon' => 'bi-fire', 'hint' => 'Pedidos en cocina.'],
                ['label' => 'Listos para servir', 'value' => Order::query()->where('status', 'listo')->count(), 'icon' => 'bi-check2-circle', 'hint' => 'Pedidos terminados para entrega.'],
                ['label' => 'Pedidos de hoy', 'value' => Order::query()->whereDate('order_date', $today)->count(), 'icon' => 'bi-calendar-day', 'hint' => 'Movimiento del día.'],
            ],
            default => [],
        };
    }

    /**
     * @return array<int, array{label:string,route:string,icon:string,description:string}>
     */
    private function quickLinksForRole(?string $roleSlug): array
    {
        $definitions = [
            'users' => ['label' => 'Usuarios', 'route' => 'admin.users.index', 'icon' => 'bi-people', 'description' => 'Gestionar cuentas y roles.'],
            'products' => ['label' => 'Productos', 'route' => 'admin.products.index', 'icon' => 'bi-egg-fried', 'description' => 'Administrar el menú.'],
            'categories' => ['label' => 'Categorías', 'route' => 'admin.categories.index', 'icon' => 'bi-tags', 'description' => 'Organizar el catálogo.'],
            'tables' => ['label' => 'Mesas', 'route' => 'admin.tables.index', 'icon' => 'bi-grid-3x3-gap', 'description' => 'Ver y organizar mesas.'],
            'orders' => ['label' => 'Pedidos', 'route' => 'admin.orders.index', 'icon' => 'bi-receipt', 'description' => 'Gestionar pedidos.'],
            'kitchen' => ['label' => 'Cocina', 'route' => 'admin.kitchen.index', 'icon' => 'bi-fire', 'description' => 'Ver cola de cocina.'],
            'sales' => ['label' => 'Ventas', 'route' => 'admin.sales.index', 'icon' => 'bi-cash-coin', 'description' => 'Registrar y revisar cobros.'],
            'reports' => ['label' => 'Reportes', 'route' => 'admin.reports.index', 'icon' => 'bi-graph-up-arrow', 'description' => 'Consultar reportes.'],
            'customers' => ['label' => 'Clientes', 'route' => 'admin.customers.index', 'icon' => 'bi-person-badge', 'description' => 'Consultar clientes.'],
        ];

        $allowed = collect(RoleAccess::modulesForRole($roleSlug))
            ->except('dashboard')
            ->keys()
            ->all();

        return collect($definitions)
            ->only($allowed)
            ->take(4)
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, Order>
     */
    private function recentOrdersForRole(?string $roleSlug, int $userId): Collection
    {
        $query = Order::query()->with(['table', 'customer', 'user'])->latest('order_date')->latest('id');

        if ($roleSlug === RoleAccess::ROLE_WAITER) {
            $query->where('user_id', $userId);
        }

        if ($roleSlug === RoleAccess::ROLE_COOK) {
            $query->whereIn('status', ['pendiente', 'en_preparacion', 'listo']);
        }

        if ($roleSlug === RoleAccess::ROLE_CASHIER) {
            $query->whereIn('status', ['listo', 'entregado', 'pagado']);
        }

        if (! in_array($roleSlug, [RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_CASHIER, RoleAccess::ROLE_WAITER, RoleAccess::ROLE_COOK], true)) {
            return collect();
        }

        return $query->limit(6)->get();
    }

    /**
     * @return Collection<int, ContactMessage>
     */
    private function recentMessagesForRole(?string $roleSlug): Collection
    {
        if ($roleSlug !== RoleAccess::ROLE_ADMIN) {
            return collect();
        }

        return ContactMessage::query()->latest()->limit(5)->get();
    }

    /**
     * @return array<int, array{label:string,count:int,class:string}>
     */
    private function tableStatusSummaryForRole(?string $roleSlug): array
    {
        if (! in_array($roleSlug, [RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_WAITER], true)) {
            return [];
        }

        return [
            ['label' => 'Disponibles', 'count' => RestaurantTable::query()->where('is_active', true)->where('status', 'disponible')->count(), 'class' => 'success'],
            ['label' => 'Ocupadas', 'count' => RestaurantTable::query()->where('is_active', true)->where('status', 'ocupada')->count(), 'class' => 'danger'],
            ['label' => 'Reservadas', 'count' => RestaurantTable::query()->where('is_active', true)->where('status', 'reservada')->count(), 'class' => 'warning'],
            ['label' => 'Mantenimiento', 'count' => RestaurantTable::query()->where('is_active', true)->where('status', 'mantenimiento')->count(), 'class' => 'secondary'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function operationalNotesForRole(?string $roleSlug): array
    {
        return match ($roleSlug) {
            RoleAccess::ROLE_ADMIN => [
                'Revisa reportes y ventas desde los módulos habilitados para control del negocio.',
                'Los indicadores mostrados provienen de datos reales registrados en la base de datos.',
                'Usa el menú lateral para acceder solo a los módulos permitidos por tu rol.',
            ],
            RoleAccess::ROLE_CASHIER => [
                'Registra cobros desde Ventas/Pagos y verifica el estado de los pedidos.',
                'Puedes revisar productos y pedidos según los permisos asignados.',
                'Los totales mostrados se calculan con pagos reales registrados en el sistema.',
            ],
            RoleAccess::ROLE_WAITER => [
                'Gestiona mesas, clientes y pedidos desde los módulos disponibles.',
                'Este panel muestra solo información y accesos permitidos para mesero.',
                'Los conteos de mesas y pedidos reflejan el estado real actual.',
            ],
            RoleAccess::ROLE_COOK => [
                'Usa la cola de cocina para actualizar el avance de preparación de los pedidos.',
                'Este panel prioriza pedidos pendientes, en preparación y listos.',
                'No se muestran datos simulados: si no hay pedidos, la cola aparecerá vacía.',
            ],
            default => ['No hay configuración de panel para este rol.'],
        };
    }
}
