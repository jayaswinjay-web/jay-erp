<?php

namespace Database\Factories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('08:00', '10:00');
        $checkOut = fake()->boolean(80) ? fake()->dateTimeBetween('16:00', '18:00') : null;

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'employee_id' => null,
            'date' => fake()->date(),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'is_present' => fake()->boolean(90),
        ];
    }
}
