<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['individual', 'business']);

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'name' => $type === 'business' ? fake()->company() : fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'zip_code' => fake()->postcode(),
            'type' => $type,
            'tax_number' => fake()->optional()->ean13(),
            'credit_limit' => fake()->randomFloat(2, 1000, 50000),
            'is_active' => true,
            'status' => 'active',
            'date_of_birth' => $type === 'individual' ? fake()->date() : null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
