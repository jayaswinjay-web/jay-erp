<?php

namespace Database\Factories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LeaveTypeFactory extends Factory
{
    protected $model = LeaveType::class;

    public function definition(): array
    {
        $types = [
            ['name' => 'Annual Leave', 'days' => 20],
            ['name' => 'Sick Leave', 'days' => 10],
            ['name' => 'Personal Leave', 'days' => 5],
            ['name' => 'Maternity Leave', 'days' => 90],
            ['name' => 'Paternity Leave', 'days' => 14],
            ['name' => 'Bereavement Leave', 'days' => 5],
            ['name' => 'Unpaid Leave', 'days' => 0],
        ];
        $type = fake()->randomElement($types);

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'name' => $type['name'],
            'description' => fake()->sentence(),
            'default_days' => $type['days'],
            'is_paid' => $type['days'] > 0,
            'is_active' => true,
            'status' => 'active',
        ];
    }
}
