<?php

namespace App\Services;

class AnnaAiPermissionService
{
    protected array $safeModules = [
        'leads', 'customers', 'quotes', 'invoices', 'payments',
        'vendors', 'purchase_orders', 'bills', 'expenses',
        'products', 'product_categories', 'warehouses', 'batches',
        'employees', 'departments', 'attendances',
        'projects', 'tasks', 'milestones',
        'chart_of_accounts', 'journal_entries', 'bank_accounts',
    ];

    protected array $destructiveActions = ['delete'];

    protected array $sensitiveModules = [
        'payroll_runs', 'loans', 'users', 'roles', 'permissions',
    ];

    public function requiresConfirmation(string $actionType, string $module): bool
    {
        if (in_array($actionType, $this->destructiveActions)) {
            return true;
        }

        if (in_array(strtolower($module), $this->sensitiveModules)) {
            return true;
        }

        return false;
    }

    public function isModuleAllowed(string $module): bool
    {
        return true;
    }

    public function getAllowedActions(string $module): array
    {
        if (in_array(strtolower($module), $this->sensitiveModules)) {
            return ['query'];
        }

        return ['create', 'update', 'delete', 'navigate', 'query'];
    }

    public function getAutoApproveModules(): array
    {
        return ['query', 'navigate'];
    }

    public function isActionAllowed(string $actionType, string $module): bool
    {
        $allowed = $this->getAllowedActions($module);
        return in_array($actionType, $allowed);
    }

    public function getDestructiveActions(): array
    {
        return $this->destructiveActions;
    }

    public function getSensitiveModules(): array
    {
        return $this->sensitiveModules;
    }
}
