<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $isService = fake()->boolean(20);
        $trackInventory = !$isService;

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'product_category_id' => null,
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->unique()->bothify('???-####')),
            'barcode' => fake()->ean13(),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 10, 5000),
            'cost' => fake()->randomFloat(2, 5, 3000),
            'weight' => fake()->randomFloat(2, 0.1, 100),
            'is_active' => true,
            'is_service' => $isService,
            'track_inventory' => $trackInventory,
            'status' => 'active',
        ];
    }
}
