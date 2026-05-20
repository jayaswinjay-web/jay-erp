<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        $statuses = ['new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won', 'lost'];
        $sources = ['website', 'referral', 'social_media', 'email_campaign', 'cold_call', 'partner'];

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'name' => fake()->company(),
            'contact_person' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'source' => fake()->randomElement($sources),
            'status' => fake()->randomElement($statuses),
            'value' => fake()->randomFloat(2, 1000, 100000),
            'expected_close_date' => fake()->dateTimeBetween('now', '+6 months'),
            'assigned_to' => null,
            'created_by' => null,
            'updated_by' => null,
            'is_converted' => false,
            'converted_at' => null,
        ];
    }
}
