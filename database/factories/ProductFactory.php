<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->randomFloat(2, 15, 800);
        $onSale = fake()->boolean(30);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::random(6),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'compare_at_price' => $onSale ? round($price * 1.3, 2) : null,
            'stock' => fake()->numberBetween(0, 120),
            'sku' => strtoupper(Str::random(8)),
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'main_image' => '/images/foto'.fake()->numberBetween(1, 5).'.svg',
            'images' => [
                '/images/foto'.fake()->numberBetween(1, 5).'.svg',
                '/images/foto'.fake()->numberBetween(1, 5).'.svg',
            ],
            'attributes' => [
                'color' => fake()->safeColorName(),
                'material' => fake()->randomElement(['aluminio', 'acero', 'cristal', 'poliéster']),
            ],
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
        ];
    }
}
