<?php

namespace App\Support;

class RoleAccess
{
    public const ROLE_ADMIN = 'administrador';
    public const ROLE_CASHIER = 'cajero';
    public const ROLE_WAITER = 'mesero';
    public const ROLE_COOK = 'cocinero';

    public static function definitions(): array
    {
        return [
            self::ROLE_ADMIN => [
                'label' => 'Administrador',
                'description' => 'Control total del sistema, usuarios, catálogo y reportes.',
            ],
            self::ROLE_CASHIER => [
                'label' => 'Cajero',
                'description' => 'Cobros, ventas y consulta operativa para atención en caja.',
            ],
            self::ROLE_WAITER => [
                'label' => 'Mesero',
                'description' => 'Gestión de mesas, clientes y pedidos del salón.',
            ],
            self::ROLE_COOK => [
                'label' => 'Cocinero',
                'description' => 'Consulta y actualización del flujo de cocina.',
            ],
        ];
    }

    public static function modules(): array
    {
        return [
            'users' => [
                'label' => 'Usuarios',
                'route' => 'admin.users.index',
                'icon' => 'bi-people',
                'roles' => [self::ROLE_ADMIN],
                'description' => 'Crear y administrar cuentas del personal.',
                'available' => true,
            ],
            'categories' => [
                'label' => 'Categorías',
                'route' => 'admin.categories.index',
                'icon' => 'bi-tags',
                'roles' => [self::ROLE_ADMIN],
                'description' => 'Organizar el catálogo del menú.',
                'available' => true,
            ],
            'products' => [
                'label' => 'Productos',
                'route' => 'admin.products.index',
                'icon' => 'bi-cup-hot',
                'roles' => [self::ROLE_ADMIN, self::ROLE_CASHIER],
                'description' => 'Gestionar platos y bebidas.',
                'available' => true,
            ],
            'tables' => [
                'label' => 'Mesas',
                'route' => 'admin.tables.index',
                'icon' => 'bi-grid-3x3-gap',
                'roles' => [self::ROLE_ADMIN, self::ROLE_WAITER],
                'description' => 'Controlar mesas y disponibilidad.',
                'available' => true,
            ],
            'reservations' => [
                'label' => 'Reservaciones',
                'route' => 'admin.reservations.index',
                'icon' => 'bi-calendar-check',
                'roles' => [self::ROLE_ADMIN, self::ROLE_WAITER],
                'description' => 'Gestionar reservas de mesas.',
                'available' => true,
            ],
            'orders' => [
                'label' => 'Pedidos',
                'route' => 'admin.orders.index',
                'icon' => 'bi-receipt',
                'roles' => [self::ROLE_ADMIN, self::ROLE_WAITER, self::ROLE_CASHIER],
                'description' => 'Registrar y seguir pedidos.',
                'available' => true,
            ],
            'kitchen' => [
                'label' => 'Cocina',
                'route' => 'admin.kitchen.index',
                'icon' => 'bi-fire',
                'roles' => [self::ROLE_ADMIN, self::ROLE_COOK],
                'description' => 'Atender pedidos en preparación.',
                'available' => true,
            ],
            'customers' => [
                'label' => 'Clientes',
                'route' => 'admin.customers.index',
                'icon' => 'bi-person-vcard',
                'roles' => [self::ROLE_ADMIN, self::ROLE_WAITER, self::ROLE_CASHIER],
                'description' => 'Registrar clientes frecuentes.',
                'available' => true,
            ],
            'sales' => [
                'label' => 'Ventas / Pagos',
                'route' => 'admin.sales.index',
                'icon' => 'bi-cash-coin',
                'roles' => [self::ROLE_ADMIN, self::ROLE_CASHIER],
                'description' => 'Cobrar pedidos y consultar ventas.',
                'available' => true,
            ],
            'reports' => [
                'label' => 'Reportes',
                'route' => 'admin.reports.index',
                'icon' => 'bi-graph-up-arrow',
                'roles' => [self::ROLE_ADMIN],
                'description' => 'Revisar indicadores del negocio.',
                'available' => true,
            ],
        ];
    }

    public static function roleLabel(?string $slug): string
    {
        return self::definitions()[$slug]['label'] ?? 'Sin rol';
    }

    public static function roleDescription(?string $slug): string
    {
        return self::definitions()[$slug]['description'] ?? 'Sin rol asignado.';
    }

    public static function allowedRoles(string $module): array
    {
        return self::modules()[$module]['roles'] ?? [];
    }

    public static function canAccessModule(?string $role, string $module): bool
    {
        if ($role === null) {
            return false;
        }

        $config = self::modules()[$module] ?? null;
        if ($config === null) {
            return false;
        }

        return in_array($role, $config['roles'], true);
    }

    public static function modulesForRole(?string $role): array
    {
        return array_filter(
            self::modules(),
            fn (array $module): bool => $role !== null && in_array($role, $module['roles'], true)
        );
    }

    public static function navigationForRole(?string $role): array
    {
        return collect(self::modulesForRole($role))
            ->map(function (array $module) {
                $module['stage'] = ($module['available'] ?? false) ? 'Disponible' : 'Próximamente';
                return $module;
            })
            ->all();
    }
}
