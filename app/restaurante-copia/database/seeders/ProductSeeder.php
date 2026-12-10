<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'entradas' => [
                ['name' => 'Tequeños de queso', 'description' => 'Crujientes tequeños rellenos de queso, acompañados de salsa de la casa.', 'price' => 18.00, 'featured' => true],
                ['name' => 'Causa limeña', 'description' => 'Papa amarilla sazonada con limón y ají, rellena de pollo.', 'price' => 22.00, 'featured' => false],
            ],
            'platos-principales' => [
                ['name' => 'Lomo saltado', 'description' => 'Clásico lomo saltado con papas fritas y arroz.', 'price' => 36.00, 'featured' => true],
                ['name' => 'Arroz con mariscos', 'description' => 'Arroz cremoso con mixtura de mariscos y toque de la casa.', 'price' => 42.00, 'featured' => true],
                ['name' => 'Pollo a la parrilla', 'description' => 'Pechuga de pollo grillada con ensalada fresca y papas.', 'price' => 32.00, 'featured' => false],
            ],
            'bebidas' => [
                ['name' => 'Limonada frozen', 'description' => 'Refrescante limonada frozen natural.', 'price' => 12.00, 'featured' => false],
                ['name' => 'Chicha morada', 'description' => 'Chicha morada casera con frutas y especias.', 'price' => 10.00, 'featured' => true],
            ],
            'postres' => [
                ['name' => 'Suspiro a la limeña', 'description' => 'Postre tradicional peruano, dulce y cremoso.', 'price' => 16.00, 'featured' => true],
                ['name' => 'Cheesecake de maracuyá', 'description' => 'Cheesecake cremoso con coulis de maracuyá.', 'price' => 18.00, 'featured' => false],
            ],
        ];

        foreach ($catalog as $categorySlug => $products) {
            $category = Category::query()->where('slug', $categorySlug)->first();
            if (! $category) {
                continue;
            }

            foreach ($products as $product) {
                Product::query()->updateOrCreate(
                    ['slug' => Str::slug($product['name'])],
                    [
                        'category_id' => $category->id,
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'image' => null,
                        'is_available' => true,
                        'is_featured' => $product['featured'],
                    ]
                );
            }
        }
    }
}
