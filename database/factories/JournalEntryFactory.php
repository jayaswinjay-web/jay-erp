<?php

namespace Database\Factories;

use App\Models\JournalEntry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class JournalEntryFactory extends Factory
{
    protected $model = JournalEntry::class;

    public function definition(): array
    {
        $totalDebit = fake()->randomFloat(2, 100, 10000);

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'reference_number' => 'JE-' . fake()->unique()->numerify('######'),
            'entry_date' => fake()->date(),
            'description' => fake()->sentence(),
            'total_debit' => $totalDebit,
            'total_credit' => $totalDebit,
            'is_posted' => fake()->boolean(80),
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
