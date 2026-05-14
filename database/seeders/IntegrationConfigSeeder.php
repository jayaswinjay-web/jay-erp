<?php

namespace Database\Seeders;

use App\Models\IntegrationConfig;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IntegrationConfigSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Acme Corporation')->first();

        if (!$company) {
            $this->command->error('Company not found. Please run CompanySeeder first.');
            return;
        }

        $integrations = [
            [
                'integration_type' => 'stripe',
                'config' => [
                    'api_key' => null,
                    'webhook_secret' => null,
                    'mode' => 'test',
                ],
            ],
            [
                'integration_type' => 'paypal',
                'config' => [
                    'client_id' => null,
                    'client_secret' => null,
                    'mode' => 'sandbox',
                ],
            ],
            [
                'integration_type' => 'slack',
                'config' => [
                    'webhook_url' => null,
                    'channel' => null,
                ],
            ],
        ];

        foreach ($integrations as $integration) {
            IntegrationConfig::firstOrCreate(
                ['company_id' => $company->id, 'integration_type' => $integration['integration_type']],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'integration_type' => $integration['integration_type'],
                    'config' => $integration['config'],
                    'is_active' => false,
                ]
            );
        }
    }
}
