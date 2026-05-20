<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Acme Corporation')->first();

        if (!$company) {
            $this->command->error('Company not found. Please run CompanySeeder first.');
            return;
        }

        $users = [
            [
                'id' => (string) Str::ulid(),
                'name' => 'Admin User',
                'email' => 'admin@acme.com',
                'password' => bcrypt('password'),
                'phone' => '+1-555-0101',
                'role' => 'Super Admin',
            ],
            [
                'id' => (string) Str::ulid(),
                'name' => 'Sales Manager',
                'email' => 'manager@acme.com',
                'password' => bcrypt('password'),
                'phone' => '+1-555-0102',
                'role' => 'Sales Manager',
            ],
            [
                'id' => (string) Str::ulid(),
                'name' => 'Staff User',
                'email' => 'staff@acme.com',
                'password' => bcrypt('password'),
                'phone' => '+1-555-0103',
                'role' => 'Staff',
            ],
            [
                'id' => (string) Str::ulid(),
                'name' => 'Accountant User',
                'email' => 'accountant@acme.com',
                'password' => bcrypt('password'),
                'phone' => '+1-555-0104',
                'role' => 'Accountant',
            ],
            [
                'id' => (string) Str::ulid(),
                'name' => 'HR Manager',
                'email' => 'hr@acme.com',
                'password' => bcrypt('password'),
                'phone' => '+1-555-0105',
                'role' => 'HR Manager',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            // Assign role
            if (!$user->hasRole($role)) {
                $user->assignRole($role);
            }

            // Attach user to company
            if (!$user->companies()->where('company_id', $company->id)->exists()) {
                $user->companies()->attach($company->id);
            }
        }
    }
}
