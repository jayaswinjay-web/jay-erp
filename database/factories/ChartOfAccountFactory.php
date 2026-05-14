<?php

namespace Database\Factories;

use App\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ChartOfAccountFactory extends Factory
{
    protected $model = ChartOfAccount::class;

    public function definition(): array
    {
        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        $type = fake()->randomElement($types);

        $prefixes = [
            'asset' => '1',
            'liability' => '2',
            'equity' => '3',
            'revenue' => '4',
            'expense' => '5',
        ];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'parent_id' => null,
            'code' => $prefixes[$type] . fake()->unique()->numerify('##'),
            'name' => fake()->words(2, true) . ' Account',
            'type' => $type,
            'description' => fake()->sentence(),
            'is_active' => true,
            'is_cash_account' => fake()->boolean(20),
            'opening_balance' => fake()->randomFloat(2, 0, 100000),
            'status' => 'active',
        ];
    }
}
