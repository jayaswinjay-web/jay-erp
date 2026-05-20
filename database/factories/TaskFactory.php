<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $statuses = ['todo', 'in_progress', 'review', 'completed', 'cancelled'];
        $priorities = ['low', 'medium', 'high', 'urgent'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'project_id' => null,
            'milestone_id' => null,
            'parent_task_id' => null,
            'assigned_to' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'due_date' => fake()->dateTimeBetween('now', '+3 months'),
            'status' => fake()->randomElement($statuses),
            'priority' => fake()->randomElement($priorities),
            'is_completed' => false,
            'estimated_hours' => fake()->randomFloat(2, 1, 40),
            'actual_hours' => fake()->randomFloat(2, 0, 50),
        ];
    }
}
