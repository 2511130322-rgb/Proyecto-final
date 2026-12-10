<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrador', 'slug' => 'administrador', 'description' => 'Acceso total al sistema.'],
            ['name' => 'Cajero', 'slug' => 'cajero', 'description' => 'Gestión de cobros y ventas.'],
            ['name' => 'Mesero', 'slug' => 'mesero', 'description' => 'Toma y gestión de pedidos.'],
            ['name' => 'Cocinero', 'slug' => 'cocinero', 'description' => 'Gestión de preparación en cocina.'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
