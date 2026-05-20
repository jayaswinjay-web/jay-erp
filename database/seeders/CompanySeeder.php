<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::firstOrCreate(
            ['name' => 'Acme Corporation'],
            [
                'id' => (string) Str::ulid(),
                'logo' => null,
                'address_line1' => '123 Business Avenue',
                'address_line2' => null,
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10001',
                'country' => 'United States',
                'phone' => '+1-555-0100',
                'email' => 'contact@acmecorp.com',
                'website' => 'https://www.acmecorp.com',
                'tax_id' => 'TAX-123456789',
                'fiscal_year_start_month' => 1,
                'currency' => 'USD',
                'currency_symbol' => '$',
                'date_format' => 'Y-m-d',
                'number_format' => 'dot_comma',
                'timezone' => 'UTC',
                'industry' => 'Technology',
                'company_size' => '50-200',
                'status' => 'active',
            ]
        );
    }
}
