<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (!$company) {
            $this->command->error('No company found. Please run CompanySeeder first.');
            return;
        }

        $settings = [
            // Company Settings
            ['key' => 'company_name', 'value' => 'Acme Corporation', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_email', 'value' => 'contact@acmecorp.com', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_phone', 'value' => '+1-555-0100', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_address', 'value' => '123 Business Avenue, New York, NY 10001', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_currency', 'value' => 'USD', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_timezone', 'value' => 'America/New_York', 'group' => 'company', 'type' => 'string'],
            ['key' => 'company_date_format', 'value' => 'Y-m-d', 'group' => 'company', 'type' => 'string'],

            // Invoice Settings
            ['key' => 'invoice_prefix', 'value' => 'INV-', 'group' => 'invoice', 'type' => 'string'],
            ['key' => 'invoice_next_number', 'value' => '1001', 'group' => 'invoice', 'type' => 'string'],
            ['key' => 'invoice_due_days', 'value' => '30', 'group' => 'invoice', 'type' => 'integer'],
            ['key' => 'invoice_terms', 'value' => 'Payment due within 30 days of invoice date.', 'group' => 'invoice', 'type' => 'text'],
            ['key' => 'invoice_footer', 'value' => 'Thank you for your business!', 'group' => 'invoice', 'type' => 'text'],

            // Bill Settings
            ['key' => 'bill_prefix', 'value' => 'BILL-', 'group' => 'bill', 'type' => 'string'],
            ['key' => 'bill_next_number', 'value' => '1001', 'group' => 'bill', 'type' => 'string'],
            ['key' => 'bill_due_days', 'value' => '30', 'group' => 'bill', 'type' => 'integer'],

            // Quote Settings
            ['key' => 'quote_prefix', 'value' => 'QUO-', 'group' => 'quote', 'type' => 'string'],
            ['key' => 'quote_next_number', 'value' => '1001', 'group' => 'quote', 'type' => 'string'],
            ['key' => 'quote_valid_days', 'value' => '30', 'group' => 'quote', 'type' => 'integer'],

            // Financial Settings
            ['key' => 'default_tax_rate', 'value' => '10', 'group' => 'financial', 'type' => 'decimal'],
            ['key' => 'enable_tax', 'value' => 'true', 'group' => 'financial', 'type' => 'boolean'],
            ['key' => 'enable_discount', 'value' => 'true', 'group' => 'financial', 'type' => 'boolean'],

            // Notification Settings
            ['key' => 'notify_invoice_paid', 'value' => 'true', 'group' => 'notification', 'type' => 'boolean'],
            ['key' => 'notify_bill_due', 'value' => 'true', 'group' => 'notification', 'type' => 'boolean'],
            ['key' => 'notify_leave_application', 'value' => 'true', 'group' => 'notification', 'type' => 'boolean'],

            // HR Settings
            ['key' => 'working_hours_per_day', 'value' => '8', 'group' => 'hr', 'type' => 'integer'],
            ['key' => 'working_days_per_week', 'value' => '5', 'group' => 'hr', 'type' => 'integer'],
            ['key' => 'default_leave_days', 'value' => '20', 'group' => 'hr', 'type' => 'integer'],
        ];

        foreach ($settings as $setting) {
            \DB::table('settings')->updateOrInsert(
                ['company_id' => $company->id, 'key' => $setting['key']],
                [
                    'id' => (string) Str::ulid(),
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'type' => $setting['type'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
