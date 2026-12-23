<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'menu_id' => Menu::factory(),
            'price' => 100000,
            'price_sale' => 0,
            'active' => 1,
            'thumb' => '/template/images/product-01.jpg',
        ];
    }
}
