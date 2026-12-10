<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Entradas', 'description' => 'Aperitivos para comenzar la experiencia.'],
            ['name' => 'Platos principales', 'description' => 'Especialidades de la casa.'],
            ['name' => 'Bebidas', 'description' => 'Bebidas frías y calientes.'],
            ['name' => 'Postres', 'description' => 'Dulces para finalizar.'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
