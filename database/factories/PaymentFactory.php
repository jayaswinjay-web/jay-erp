<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $methods = ['cash', 'bank_transfer', 'credit_card', 'debit_card', 'check', 'paypal', 'stripe'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'customer_id' => null,
            'invoice_id' => null,
            'payment_number' => 'PAY-' . fake()->unique()->numerify('######'),
            'amount' => fake()->randomFloat(2, 50, 5000),
            'payment_date' => fake()->date(),
            'payment_method' => fake()->randomElement($methods),
            'reference' => fake()->optional()->uuid(),
            'is_reconciled' => fake()->boolean(30),
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
