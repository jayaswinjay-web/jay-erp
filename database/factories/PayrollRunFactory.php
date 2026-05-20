<?php

namespace Database\Factories;

use App\Models\PayrollRun;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PayrollRunFactory extends Factory
{
    protected $model = PayrollRun::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-3 months', 'now');
        $endDate = clone $startDate;
        $endDate->modify('+14 days');

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'run_date' => fake()->date(),
            'period_start' => $startDate->format('Y-m-d'),
            'period_end' => $endDate->format('Y-m-d'),
            'is_processed' => fake()->boolean(70),
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
