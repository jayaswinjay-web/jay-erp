<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $statuses = ['planning', 'in_progress', 'on_hold', 'completed', 'cancelled'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'customer_id' => null,
            'project_manager_id' => null,
            'name' => fake()->words(3, true) . ' Project',
            'description' => fake()->paragraph(),
            'start_date' => fake()->date(),
            'end_date' => fake()->dateTimeBetween('+1 month', '+1 year'),
            'budget' => fake()->randomFloat(2, 10000, 500000),
            'status' => fake()->randomElement($statuses),
            'is_completed' => false,
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
