<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'name' => fake()->company(),
            'contact_person' => fake()->name(),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'zip_code' => fake()->postcode(),
            'tax_number' => fake()->optional()->ean13(),
            'credit_limit' => fake()->randomFloat(2, 1000, 100000),
            'is_active' => true,
            'status' => 'active',
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
