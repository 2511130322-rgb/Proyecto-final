<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['name' => 'Mesa 1', 'capacity' => 2, 'location' => 'Salón principal', 'status' => 'disponible'],
            ['name' => 'Mesa 2', 'capacity' => 4, 'location' => 'Salón principal', 'status' => 'disponible'],
            ['name' => 'Mesa 3', 'capacity' => 4, 'location' => 'Salón principal', 'status' => 'disponible'],
            ['name' => 'Mesa 4', 'capacity' => 6, 'location' => 'Terraza', 'status' => 'disponible'],
            ['name' => 'Mesa 5', 'capacity' => 2, 'location' => 'Terraza', 'status' => 'disponible'],
            ['name' => 'Mesa 6', 'capacity' => 8, 'location' => 'Zona VIP', 'status' => 'disponible'],
        ];

        foreach ($tables as $table) {
            RestaurantTable::query()->updateOrCreate(
                ['name' => $table['name']],
                $table + ['is_active' => true]
            );
        }
    }
}
