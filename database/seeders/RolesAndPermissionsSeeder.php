<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $superAdminPermissions = [
            'view dashboard',
            'view companies', 'create companies', 'edit companies', 'delete companies',
            'view promo codes', 'create promo codes', 'edit promo codes', 'delete promo codes',
            'manage system settings',
        ];

        $enterpriseAdminPermissions = [
            'view dashboard',
            'view settings', 'edit settings',
            'view company users', 'create company users', 'edit company users', 'delete company users',
            'view roles', 'create roles', 'edit roles',
            
            'view leads', 'create leads', 'edit leads', 'delete leads', 'convert leads',
            'view customers', 'create customers', 'edit customers', 'delete customers',
            'view quotes', 'create quotes', 'edit quotes', 'delete quotes', 'send quotes',
            'view sales orders', 'create sales orders', 'edit sales orders', 'delete sales orders',
            'view invoices', 'create invoices', 'edit invoices', 'delete invoices', 'send invoices', 'record payments',
            'view payments', 'create payments', 'edit payments', 'delete payments',
            'view credit notes', 'create credit notes', 'edit credit notes', 'delete credit notes',
            
            'view vendors', 'create vendors', 'edit vendors', 'delete vendors',
            'view purchase orders', 'create purchase orders', 'edit purchase orders', 'delete purchase orders',
            'view bills', 'create bills', 'edit bills', 'delete bills', 'record bill payments',
            'view expenses', 'create expenses', 'edit expenses', 'delete expenses', 'approve expenses',
            
            'view products', 'create products', 'edit products', 'delete products',
            'view product categories', 'create product categories', 'edit product categories', 'delete product categories',
            'view warehouses', 'create warehouses', 'edit warehouses', 'delete warehouses',
            'view stock', 'adjust stock', 'view stock movements',
            'view batches', 'create batches', 'edit batches', 'delete batches',
            
            'view work centers', 'create work centers', 'edit work centers', 'delete work centers',
            'view bill of materials', 'create bill of materials', 'edit bill of materials', 'delete bill of materials',
            'view work orders', 'create work orders', 'edit work orders', 'delete work orders',
            'view quality checklists', 'create quality checklists', 'edit quality checklists', 'delete quality checklists',
            
            'view chart of accounts', 'create chart of accounts', 'edit chart of accounts', 'delete chart of accounts',
            'view journal entries', 'create journal entries', 'edit journal entries', 'post journal entries',
            'view bank accounts', 'create bank accounts', 'edit bank accounts', 'delete bank accounts',
            'view budgets', 'create budgets', 'edit budgets', 'delete budgets',
            'view cost centers', 'create cost centers', 'edit cost centers', 'delete cost centers',
            'view taxes', 'create taxes', 'edit taxes', 'delete taxes',
            'view financial reports', 'view tax reports',
            
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view departments', 'create departments', 'edit departments', 'delete departments',
            'view attendance', 'create attendance', 'edit attendance',
            'view leave types', 'create leave types', 'edit leave types', 'delete leave types',
            'view leave applications', 'create leave applications', 'approve leave applications',
            'view payroll', 'process payroll', 'view salary slips',
            'view shifts', 'create shifts', 'edit shifts', 'delete shifts',
            'view holidays', 'create holidays', 'edit holidays', 'delete holidays',
            'view salary components', 'create salary components', 'edit salary components', 'delete salary components',
            'view loans', 'create loans', 'edit loans', 'approve loans', 'delete loans',
            'view expense claims', 'create expense claims', 'edit expense claims', 'approve expense claims', 'delete expense claims',
            'view job positions', 'create job positions', 'edit job positions', 'delete job positions',
            'view applicants', 'create applicants', 'edit applicants', 'delete applicants',
            'view interviews', 'create interviews', 'edit interviews', 'delete interviews',
            
            'view projects', 'create projects', 'edit projects', 'delete projects',
            'view tasks', 'create tasks', 'edit tasks', 'delete tasks',
            'view milestones', 'create milestones', 'edit milestones', 'delete milestones',
            'view timesheets', 'create timesheets', 'edit timesheets', 'approve timesheets',
            
            'view documents', 'create documents', 'edit documents', 'delete documents',
            'view document folders', 'create document folders', 'edit document folders', 'delete document folders',
            'view workflows', 'create workflows', 'edit workflows', 'delete workflows',
            'view integrations', 'create integrations', 'edit integrations', 'delete integrations',
        ];

        $accountantPermissions = [
            'view dashboard',
            'view chart of accounts', 'view journal entries', 'create journal entries', 'edit journal entries', 'post journal entries',
            'view bank accounts', 'view budgets', 'view cost centers', 'view taxes', 'view financial reports', 'view tax reports',
            'view invoices', 'record payments', 'view payments', 'view credit notes',
            'view bills', 'record bill payments',
            'view expenses', 'create expenses', 'edit expenses',
        ];

        $hrManagerPermissions = [
            'view dashboard',
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view departments', 'create departments', 'edit departments', 'delete departments',
            'view attendance', 'create attendance', 'edit attendance',
            'view leave types', 'create leave types', 'edit leave types', 'delete leave types',
            'view leave applications', 'create leave applications', 'approve leave applications',
            'view payroll', 'process payroll', 'view salary slips',
            'view shifts', 'create shifts', 'edit shifts', 'delete shifts',
            'view holidays', 'create holidays', 'edit holidays', 'delete holidays',
            'view salary components', 'create salary components', 'edit salary components',
            'view loans', 'create loans', 'edit loans', 'approve loans', 'delete loans',
            'view expense claims', 'create expense claims', 'edit expense claims', 'approve expense claims',
            'view job positions', 'create job positions', 'edit job positions', 'delete job positions',
            'view applicants', 'create applicants', 'edit applicants', 'delete applicants',
            'view interviews', 'create interviews', 'edit interviews',
        ];

        $salesManagerPermissions = [
            'view dashboard',
            'view leads', 'create leads', 'edit leads', 'delete leads', 'convert leads',
            'view customers', 'create customers', 'edit customers', 'delete customers',
            'view quotes', 'create quotes', 'edit quotes', 'delete quotes', 'send quotes',
            'view sales orders', 'create sales orders', 'edit sales orders', 'delete sales orders',
            'view invoices', 'create invoices', 'edit invoices', 'delete invoices', 'send invoices', 'record payments',
            'view payments',
            'view credit notes', 'create credit notes', 'edit credit notes',
            'view projects', 'view tasks',
        ];

        $purchaseManagerPermissions = [
            'view dashboard',
            'view vendors', 'create vendors', 'edit vendors', 'delete vendors',
            'view purchase orders', 'create purchase orders', 'edit purchase orders', 'delete purchase orders',
            'view bills', 'create bills', 'edit bills', 'delete bills', 'record bill payments',
            'view expenses', 'create expenses', 'edit expenses', 'delete expenses', 'approve expenses',
        ];

        $warehouseManagerPermissions = [
            'view dashboard',
            'view products', 'create products', 'edit products', 'delete products',
            'view product categories', 'create product categories', 'edit product categories', 'delete product categories',
            'view warehouses', 'create warehouses', 'edit warehouses', 'delete warehouses',
            'view stock', 'adjust stock', 'view stock movements',
            'view batches', 'create batches', 'edit batches', 'delete batches',
        ];

        $manufacturingManagerPermissions = [
            'view dashboard',
            'view work centers', 'create work centers', 'edit work centers', 'delete work centers',
            'view bill of materials', 'create bill of materials', 'edit bill of materials', 'delete bill of materials',
            'view work orders', 'create work orders', 'edit work orders', 'delete work orders',
            'view quality checklists', 'create quality checklists', 'edit quality checklists',
            'view products', 'view stock', 'view batches',
        ];

        $projectManagerPermissions = [
            'view dashboard',
            'view projects', 'create projects', 'edit projects', 'delete projects',
            'view tasks', 'create tasks', 'edit tasks', 'delete tasks',
            'view milestones', 'create milestones', 'edit milestones', 'delete milestones',
            'view timesheets', 'create timesheets', 'edit timesheets', 'approve timesheets',
            'view expenses', 'create expenses', 'edit expenses',
        ];

        $staffPermissions = [
            'view dashboard',
            'view leads', 'create leads', 'edit leads',
            'view customers', 'create customers',
            'view quotes', 'create quotes',
            'view products', 'view warehouses', 'view stock',
            'view attendance', 'create attendance',
            'view leave applications', 'create leave applications',
        ];

        $allPermissions = array_unique(array_merge(
            $superAdminPermissions, $enterpriseAdminPermissions, $accountantPermissions,
            $hrManagerPermissions, $salesManagerPermissions, $purchaseManagerPermissions,
            $warehouseManagerPermissions, $manufacturingManagerPermissions,
            $projectManagerPermissions, $staffPermissions
        ));

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($superAdminPermissions);

        $enterpriseAdmin = Role::firstOrCreate(['name' => 'Enterprise Admin', 'guard_name' => 'web']);
        $enterpriseAdmin->syncPermissions($enterpriseAdminPermissions);

        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions($accountantPermissions);

        $hrManager = Role::firstOrCreate(['name' => 'HR Manager', 'guard_name' => 'web']);
        $hrManager->syncPermissions($hrManagerPermissions);

        $salesManager = Role::firstOrCreate(['name' => 'Sales Manager', 'guard_name' => 'web']);
        $salesManager->syncPermissions($salesManagerPermissions);

        $purchaseManager = Role::firstOrCreate(['name' => 'Purchase Manager', 'guard_name' => 'web']);
        $purchaseManager->syncPermissions($purchaseManagerPermissions);

        $warehouseManager = Role::firstOrCreate(['name' => 'Warehouse Manager', 'guard_name' => 'web']);
        $warehouseManager->syncPermissions($warehouseManagerPermissions);

        $manufacturingManager = Role::firstOrCreate(['name' => 'Manufacturing Manager', 'guard_name' => 'web']);
        $manufacturingManager->syncPermissions($manufacturingManagerPermissions);

        $projectManager = Role::firstOrCreate(['name' => 'Project Manager', 'guard_name' => 'web']);
        $projectManager->syncPermissions($projectManagerPermissions);

        $staff = Role::firstOrCreate(['name' => 'Staff', 'guard_name' => 'web']);
        $staff->syncPermissions($staffPermissions);
    }
}
