<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;

class SetupWizardService
{
    public function list(array $f = []): LengthAwarePaginator { return new LengthAwarePaginator(new \Illuminate\Support\Collection(), 0, 20); }
    public function find(string $id) { return null; }
    public function create(array $d) { return new \stdClass(); }
    public function update(string $id, array $d) { return new \stdClass(); }
    public function delete(string $id) { return true; }
    public function getStats(): array {
        return ['total_companies' => Company::count()];
    }

    public function step1(array $data)
    {
        session(['setup.company' => [
            'name' => $data['company_name'] ?? '',
            'email' => $data['company_email'] ?? '',
        ]]);
    }

    public function step2(array $data)
    {
        session(['setup.admin' => [
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
        ]]);
    }

    public function step3(array $data)
    {
        $companyData = session('setup.company', []);
        $adminData = session('setup.admin', []);

        $company = Company::create([
            'name' => $companyData['name'] ?? 'My Company',
            'email' => $companyData['email'] ?? '',
            'status' => 'active',
        ]);

        $user = User::create([
            'name' => $adminData['name'] ?? 'Admin',
            'email' => $adminData['email'] ?? 'admin@example.com',
            'password' => Hash::make($data['password'] ?? 'password'),
            'status' => 'active',
        ]);

        $user->companies()->attach($company->id, ['role' => 'admin', 'status' => 'active']);

        session()->forget(['setup.company', 'setup.admin']);
    }

    public function complete()
    {
        //
    }
}
