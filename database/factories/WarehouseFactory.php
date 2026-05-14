<?php

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class WarehouseFactory extends Factory
{
    protected $model = Warehouse::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'name' => fake()->randomElement(['Main Warehouse', 'North Warehouse', 'South Warehouse', 'East Warehouse', 'West Warehouse', 'Central Depot']) . ' ' . fake()->word(),
            'code' => strtoupper(fake()->unique()->lexify('WH???')),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'zip_code' => fake()->postcode(),
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
