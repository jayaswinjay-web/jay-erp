<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        $categories = ['Travel', 'Office Supplies', 'Utilities', 'Marketing', 'Software', 'Meals', 'Transportation', 'Training'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'vendor_id' => null,
            'expense_number' => 'EXP-' . fake()->unique()->numerify('######'),
            'category' => fake()->randomElement($categories),
            'description' => fake()->sentence(),
            'amount' => fake()->randomFloat(2, 10, 2000),
            'expense_date' => fake()->date(),
            'is_reimbursable' => fake()->boolean(40),
            'is_billable' => fake()->boolean(30),
            'is_approved' => fake()->boolean(70),
            'approved_by' => null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
