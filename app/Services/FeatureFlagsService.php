<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Cache;

class FeatureFlagsService
{
    protected static array $defaultFeatures = [
        // Core CRM
        'crm.leads' => ['name' => 'Lead Management', 'description' => 'Track and manage leads'],
        'crm.customers' => ['name' => 'Customer Management', 'description' => 'Manage customer database'],
        'crm.quotes' => ['name' => 'Quotes & Proposals', 'description' => 'Create quotes and proposals'],
        
        // Sales
        'sales.invoices' => ['name' => 'Invoicing', 'description' => 'Create and manage invoices'],
        'sales.payments' => ['name' => 'Payment Tracking', 'description' => 'Track customer payments'],
        'sales.orders' => ['name' => 'Sales Orders', 'description' => 'Manage sales orders'],
        
        // Purchase
        'purchase.vendors' => ['name' => 'Vendor Management', 'description' => 'Manage vendors'],
        'purchase.orders' => ['name' => 'Purchase Orders', 'description' => 'Create purchase orders'],
        'purchase.bills' => ['name' => 'Bills', 'description' => 'Track vendor bills'],
        
        // Inventory
        'inventory.products' => ['name' => 'Products', 'description' => 'Product catalog'],
        'inventory.stock' => ['name' => 'Stock Management', 'description' => 'Track inventory'],
        'inventory.warehouses' => ['name' => 'Warehouses', 'description' => 'Multiple warehouse support'],
        
        // Finance
        'finance.accounts' => ['name' => 'Chart of Accounts', 'description' => 'Financial accounts'],
        'finance.journal' => ['name' => 'Journal Entries', 'description' => 'General ledger'],
        'finance.reports' => ['name' => 'Financial Reports', 'description' => 'Reports and analytics'],
        
        // HR
        'hr.employees' => ['name' => 'Employees', 'description' => 'Employee management'],
        'hr.payroll' => ['name' => 'Payroll', 'description' => 'Process payroll'],
        'hr.attendance' => ['name' => 'Attendance', 'description' => 'Track attendance'],
        
        // Projects
        'projects.management' => ['name' => 'Project Management', 'description' => 'Manage projects'],
        'projects.tasks' => ['name' => 'Task Management', 'description' => 'Task tracking'],
        
        // Advanced
        'api.access' => ['name' => 'API Access', 'description' => 'REST API access'],
        'webhooks' => ['name' => 'Webhooks', 'description' => 'Webhook integrations'],
        'custom.domain' => ['name' => 'Custom Domain', 'description' => 'White-label domain'],
        'data.export' => ['name' => 'Data Export', 'description' => 'Export data'],
        '2fa' => ['name' => 'Two-Factor Auth', 'description' => 'Enhanced security'],
    ];
    
    public function getAllFeatures(): array
    {
        return self::$defaultFeatures;
    }
    
    public function isEnabled(Company $company, string $feature): bool
    {
        $companyFeatures = $company->settings->features ?? [];
        return in_array($feature, $companyFeatures);
    }
    
    public function enableFeature(Company $company, string $feature): void
    {
        $features = $company->settings->features ?? [];
        if (!in_array($feature, $features)) {
            $features[] = $feature;
            $company->settings->update(['features' => $features]);
        }
    }
    
    public function disableFeature(Company $company, string $feature): void
    {
        $features = $company->settings->features ?? [];
        $features = array_filter($features, fn($f) => $f !== $feature);
        $company->settings->update(['features' => array_values($features)]);
    }
    
    public function hasFeature(Company $company, string $feature): bool
    {
        // Check subscription plan features first
        $subscription = $company->subscription;
        if ($subscription && $subscription->hasFeature($feature)) {
            return true;
        }
        
        // Then check custom enabled features
        return $this->isEnabled($company, $feature);
    }
    
    public function getEnabledFeatures(Company $company): array
    {
        $subscription = $company->subscription;
        $features = $subscription ? $subscription->plan->features ?? [] : [];
        
        $customFeatures = $company->settings->features ?? [];
        
        return array_unique(array_merge($features, $customFeatures));
    }
    
    public function getAvailableFeatures(Company $company): array
    {
        $enabled = $this->getEnabledFeatures($company);
        
        return array_map(function ($key, $feature) use ($enabled) {
            return [
                'key' => $key,
                'name' => $feature['name'],
                'description' => $feature['description'],
                'enabled' => in_array($key, $enabled),
            ];
        }, array_keys(self::$defaultFeatures), self::$defaultFeatures);
    }
}