<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        $name = fake()->company();

        return [
            'id' => (string) Str::ulid(),
            'name' => $name,
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'zip_code' => fake()->postcode(),
            'tax_number' => fake()->ean13(),
            'tax_rate' => fake()->randomFloat(2, 0, 25),
            'currency' => fake()->randomElement(['USD', 'EUR', 'GBP', 'INR', 'CAD', 'AUD']),
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
