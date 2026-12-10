<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@restaurante.com',
                'phone' => '999999999',
                'password' => 'Admin12345',
                'role_slug' => 'administrador',
            ],
            [
                'name' => 'Cajero Demo',
                'email' => 'cajero@restaurante.com',
                'phone' => '988888888',
                'password' => 'Cajero12345',
                'role_slug' => 'cajero',
            ],
            [
                'name' => 'Mesero Demo',
                'email' => 'mesero@restaurante.com',
                'phone' => '977777777',
                'password' => 'Mesero12345',
                'role_slug' => 'mesero',
            ],
            [
                'name' => 'Cocinero Demo',
                'email' => 'cocinero@restaurante.com',
                'phone' => '966666666',
                'password' => 'Cocinero12345',
                'role_slug' => 'cocinero',
            ],
        ];

        foreach ($users as $userData) {
            $role = Role::query()->where('slug', $userData['role_slug'])->first();

            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'role_id' => $role?->id,
                    'name' => $userData['name'],
                    'phone' => $userData['phone'],
                    'password' => Hash::make($userData['password']),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
