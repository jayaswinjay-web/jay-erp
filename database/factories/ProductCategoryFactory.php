<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductCategoryFactory extends Factory
{
    protected $model = ProductCategory::class;

    public function definition(): array
    {
        $categories = ['Electronics', 'Office Supplies', 'Furniture', 'Software', 'Hardware', 'Services', 'Raw Materials', 'Finished Goods'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'parent_id' => null,
            'name' => fake()->randomElement($categories) . ' ' . fake()->word(),
            'description' => fake()->sentence(),
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
