<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        $departments = [
            'Engineering', 'Sales', 'Marketing', 'Human Resources', 'Finance',
            'Operations', 'Customer Support', 'Research & Development', 'Legal', 'IT'
        ];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'head_id' => null,
            'name' => fake()->unique()->randomElement($departments),
            'description' => fake()->sentence(),
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
