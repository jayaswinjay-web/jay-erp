<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $departments = ['Engineering', 'Sales', 'Marketing', 'HR', 'Finance', 'Operations'];
        $positions = ['Manager', 'Senior Associate', 'Associate', 'Intern', 'Director', 'Coordinator'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'user_id' => null,
            'department_id' => null,
            'reporting_to_id' => null,
            'employee_id' => 'EMP' . fake()->unique()->numerify('####'),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'zip_code' => fake()->postcode(),
            'position' => fake()->randomElement($positions),
            'department' => fake()->randomElement($departments),
            'hire_date' => fake()->date(),
            'birth_date' => fake()->date(),
            'salary' => fake()->randomFloat(2, 30000, 150000),
            'is_active' => true,
            'is_head_of_department' => false,
            'status' => 'active',
        ];
    }
}
