<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Acme Corporation')->first();

        if (!$company) {
            $this->command->error('Company not found. Please run CompanySeeder first.');
            return;
        }

        $accounts = [
            // Assets (1000-1999)
            ['code' => '1000', 'name' => 'Cash', 'type' => 'asset'],
            ['code' => '1100', 'name' => 'Bank Account', 'type' => 'asset'],
            ['code' => '1200', 'name' => 'Accounts Receivable', 'type' => 'asset'],
            ['code' => '1300', 'name' => 'Inventory', 'type' => 'asset'],
            ['code' => '1400', 'name' => 'Prepaid Expenses', 'type' => 'asset'],
            ['code' => '1500', 'name' => 'Fixed Assets', 'type' => 'asset'],
            ['code' => '1510', 'name' => 'Accumulated Depreciation', 'type' => 'asset'],

            // Liabilities (2000-2999)
            ['code' => '2000', 'name' => 'Accounts Payable', 'type' => 'liability'],
            ['code' => '2100', 'name' => 'Accrued Expenses', 'type' => 'liability'],
            ['code' => '2200', 'name' => 'Tax Payable', 'type' => 'liability'],
            ['code' => '2300', 'name' => 'Loans Payable', 'type' => 'liability'],

            // Equity (3000-3999)
            ['code' => '3000', 'name' => "Owner's Equity", 'type' => 'equity'],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity'],

            // Revenue (4000-4999)
            ['code' => '4000', 'name' => 'Sales Revenue', 'type' => 'revenue'],
            ['code' => '4100', 'name' => 'Service Revenue', 'type' => 'revenue'],
            ['code' => '4200', 'name' => 'Interest Income', 'type' => 'revenue'],

            // Cost of Goods Sold (5000-5999)
            ['code' => '5000', 'name' => 'Cost of Goods Sold', 'type' => 'cogs'],
            ['code' => '5100', 'name' => 'Purchase Returns', 'type' => 'cogs'],

            // Expenses (6000-6999)
            ['code' => '6000', 'name' => 'Salaries and Wages', 'type' => 'expense'],
            ['code' => '6100', 'name' => 'Rent Expense', 'type' => 'expense'],
            ['code' => '6200', 'name' => 'Utilities Expense', 'type' => 'expense'],
            ['code' => '6300', 'name' => 'Office Supplies', 'type' => 'expense'],
            ['code' => '6400', 'name' => 'Marketing Expense', 'type' => 'expense'],
            ['code' => '6500', 'name' => 'Travel Expense', 'type' => 'expense'],
            ['code' => '6600', 'name' => 'Insurance Expense', 'type' => 'expense'],
            ['code' => '6700', 'name' => 'Depreciation Expense', 'type' => 'expense'],
            ['code' => '6800', 'name' => 'Tax Expense', 'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::firstOrCreate(
                ['company_id' => $company->id, 'code' => $account['code']],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'name' => $account['name'],
                    'type' => $account['type'],
                    'description' => $account['name'],
                    'status' => 'active',
                    'is_system' => true,
                ]
            );
        }
    }
}
