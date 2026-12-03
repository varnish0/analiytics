<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Objetos de Autor',
            'Arte Transversal',
            'Edición Limitada',
            'Experiencias',
            'Mobiliario',
            'Iluminación',
        ];

        foreach ($categoryNames as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Colección '.$name.'.', 'is_active' => true],
            );
        }

        if (Product::count() === 0) {
            Product::factory()->count(40)->create();
        }
    }
}
