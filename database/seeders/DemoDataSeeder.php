<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Warehouse;
use App\Models\Invoice;
use App\Models\Bill;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Project;
use App\Models\Task;
use App\Models\Lead;
use App\Models\PayrollRun;
use App\Models\Attendance;
use App\Models\LeaveType;
use App\Models\User;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Acme Corporation')->first();

        if (!$company) {
            $this->command->error('Company not found. Please run CompanySeeder first.');
            return;
        }

        $this->command->info('Creating demo data for Acme Corporation...');

        // Create Users (if not exist)
        $admin = User::where('email', 'admin@acme.com')->first();
        $manager = User::where('email', 'manager@acme.com')->first();
        $staff = User::where('email', 'staff@acme.com')->first();

        // Create 5 categories
        $this->command->info('Creating product categories...');
        $categories = [];
        $categoryNames = ['Electronics', 'Office Supplies', 'Furniture', 'Software', 'Hardware'];
        foreach ($categoryNames as $catName) {
            $category = ProductCategory::firstOrCreate(
                ['company_id' => $company->id, 'name' => $catName],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'parent_id' => null,
                    'name' => $catName,
                    'description' => $catName . ' category',
                    'is_active' => true,
                    'status' => 'active',
                ]
            );
            $categories[] = $category;
        }

        // Create 2 warehouses
        $this->command->info('Creating warehouses...');
        $warehouses = [];
        $warehouseData = [
            ['name' => 'Main Warehouse', 'code' => 'WH001'],
            ['name' => 'Secondary Warehouse', 'code' => 'WH002'],
        ];
        foreach ($warehouseData as $wh) {
            $warehouse = Warehouse::firstOrCreate(
                ['company_id' => $company->id, 'code' => $wh['code']],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'name' => $wh['name'],
                    'code' => $wh['code'],
                    'address' => fake()->streetAddress(),
                    'city' => 'New York',
                    'state' => 'NY',
                    'country' => 'United States',
                    'zip_code' => '10001',
                    'is_active' => true,
                    'status' => 'active',
                ]
            );
            $warehouses[] = $warehouse;
        }

        // Create 20 customers
        $this->command->info('Creating 20 customers...');
        $customers = [];
        for ($i = 0; $i < 20; $i++) {
            $customer = Customer::firstOrCreate(
                ['company_id' => $company->id, 'email' => fake()->unique()->safeEmail()],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'name' => fake()->company(),
                    'contact_person' => fake()->name(),
                    'email' => fake()->unique()->safeEmail(),
                    'phone' => fake()->phoneNumber(),
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'country' => fake()->country(),
                    'zip_code' => fake()->postcode(),
                    'type' => fake()->randomElement(['individual', 'business']),
                    'tax_number' => fake()->optional()->ean13(),
                    'credit_limit' => fake()->randomFloat(2, 1000, 50000),
                    'is_active' => true,
                    'status' => 'active',
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                ]
            );
            $customers[] = $customer;
        }

        // Create 10 vendors
        $this->command->info('Creating 10 vendors...');
        $vendors = [];
        for ($i = 0; $i < 10; $i++) {
            $vendor = Vendor::firstOrCreate(
                ['company_id' => $company->id, 'email' => fake()->unique()->companyEmail()],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'name' => fake()->company(),
                    'contact_person' => fake()->name(),
                    'email' => fake()->unique()->companyEmail(),
                    'phone' => fake()->phoneNumber(),
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'country' => fake()->country(),
                    'zip_code' => fake()->postcode(),
                    'tax_number' => fake()->optional()->ean13(),
                    'credit_limit' => fake()->randomFloat(2, 1000, 100000),
                    'is_active' => true,
                    'status' => 'active',
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                ]
            );
            $vendors[] = $vendor;
        }

        // Create 50 products across categories
        $this->command->info('Creating 50 products...');
        $products = [];
        for ($i = 0; $i < 50; $i++) {
            $category = $categories[$i % 5];
            $isService = fake()->boolean(20);
            $product = Product::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'product_category_id' => $category->id,
                'name' => fake()->words(3, true),
                'sku' => strtoupper(fake()->unique()->bothify('???-####')),
                'barcode' => fake()->ean13(),
                'description' => fake()->sentence(),
                'price' => fake()->randomFloat(2, 10, 5000),
                'cost' => fake()->randomFloat(2, 5, 3000),
                'weight' => fake()->randomFloat(2, 0.1, 100),
                'is_active' => true,
                'is_service' => $isService,
                'track_inventory' => !$isService,
                'status' => 'active',
            ]);
            $products[] = $product;

            // Create stock records for non-service products
            if (!$isService) {
                foreach ($warehouses as $warehouse) {
                    Stock::firstOrCreate(
                        [
                            'company_id' => $company->id,
                            'product_id' => $product->id,
                            'warehouse_id' => $warehouse->id,
                        ],
                        [
                            'id' => (string) Str::ulid(),
                            'company_id' => $company->id,
                            'product_id' => $product->id,
                            'warehouse_id' => $warehouse->id,
                            'quantity' => fake()->numberBetween(0, 1000),
                            'reserved_quantity' => 0,
                        ]
                    );
                }
            }
        }

        // Create 50 leads
        $this->command->info('Creating 50 leads...');
        $leadStatuses = ['new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won', 'lost'];
        for ($i = 0; $i < 50; $i++) {
            Lead::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'name' => fake()->company(),
                'contact_person' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => fake()->phoneNumber(),
                'source' => fake()->randomElement(['website', 'referral', 'social_media', 'email_campaign', 'cold_call']),
                'status' => fake()->randomElement($leadStatuses),
                'value' => fake()->randomFloat(2, 1000, 100000),
                'expected_close_date' => fake()->dateTimeBetween('now', '+6 months'),
                'assigned_to' => fake()->randomElement([$manager?->id, $staff?->id]),
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
                'is_converted' => false,
                'converted_at' => null,
            ]);
        }

        // Create 4 departments
        $this->command->info('Creating 4 departments...');
        $departments = [];
        $deptNames = ['Engineering', 'Sales', 'Human Resources', 'Finance'];
        foreach ($deptNames as $deptName) {
            $dept = Department::firstOrCreate(
                ['company_id' => $company->id, 'name' => $deptName],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'head_id' => null,
                    'name' => $deptName,
                    'description' => $deptName . ' department',
                    'is_active' => true,
                    'status' => 'active',
                ]
            );
            $departments[] = $dept;
        }

        // Create 15 employees across departments
        $this->command->info('Creating 15 employees...');
        $employees = [];
        for ($i = 0; $i < 15; $i++) {
            $dept = $departments[$i % 4];
            $employee = Employee::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'user_id' => null,
                'department_id' => $dept->id,
                'reporting_to_id' => null,
                'employee_id' => 'EMP' . fake()->unique()->numerify('####'),
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => fake()->phoneNumber(),
                'address' => fake()->streetAddress(),
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'United States',
                'zip_code' => '10001',
                'position' => fake()->randomElement(['Manager', 'Senior Associate', 'Associate', 'Intern']),
                'department' => $dept->name,
                'hire_date' => fake()->date(),
                'birth_date' => fake()->date(),
                'salary' => fake()->randomFloat(2, 30000, 150000),
                'is_active' => true,
                'is_head_of_department' => ($i % 4 == 0),
                'status' => 'active',
            ]);
            $employees[] = $employee;

            // Create attendance records for past 30 days
            for ($day = 30; $day >= 0; $day--) {
                $date = now()->subDays($day)->format('Y-m-d');
                Attendance::firstOrCreate(
                    ['company_id' => $company->id, 'employee_id' => $employee->id, 'date' => $date],
                    [
                        'id' => (string) Str::ulid(),
                        'company_id' => $company->id,
                        'employee_id' => $employee->id,
                        'date' => $date,
                        'check_in' => fake()->boolean(90) ? now()->subDays($day)->setTime(8, 0, 0) : null,
                        'check_out' => fake()->boolean(80) ? now()->subDays($day)->setTime(17, 0, 0) : null,
                        'is_present' => fake()->boolean(90),
                    ]
                );
            }
        }

        // Create leave types
        $this->command->info('Creating leave types...');
        $leaveTypesData = [
            ['name' => 'Annual Leave', 'days' => 20, 'is_paid' => true],
            ['name' => 'Sick Leave', 'days' => 10, 'is_paid' => true],
            ['name' => 'Personal Leave', 'days' => 5, 'is_paid' => true],
            ['name' => 'Maternity Leave', 'days' => 90, 'is_paid' => true],
            ['name' => 'Unpaid Leave', 'days' => 0, 'is_paid' => false],
        ];
        foreach ($leaveTypesData as $ltData) {
            LeaveType::firstOrCreate(
                ['company_id' => $company->id, 'name' => $ltData['name']],
                [
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'name' => $ltData['name'],
                    'description' => $ltData['name'] . ' description',
                    'default_days' => $ltData['days'],
                    'is_paid' => $ltData['is_paid'],
                    'is_active' => true,
                    'status' => 'active',
                ]
            );
        }

        // Create 2 projects with 10 tasks each
        $this->command->info('Creating 2 projects with tasks...');
        for ($p = 0; $p < 2; $p++) {
            $project = Project::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'customer_id' => $customers[$p]->id,
                'project_manager_id' => $manager?->id,
                'name' => fake()->words(3, true) . ' Project',
                'description' => fake()->paragraph(),
                'start_date' => fake()->date(),
                'end_date' => fake()->dateTimeBetween('+1 month', '+1 year'),
                'budget' => fake()->randomFloat(2, 10000, 500000),
                'status' => 'in_progress',
                'is_completed' => false,
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);

            // Create 10 tasks for this project
            for ($t = 0; $t < 10; $t++) {
                Task::create([
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'project_id' => $project->id,
                    'milestone_id' => null,
                    'parent_task_id' => null,
                    'assigned_to' => $employees[$t % 15]->id,
                    'title' => fake()->sentence(4),
                    'description' => fake()->paragraph(),
                    'due_date' => fake()->dateTimeBetween('now', '+3 months'),
                    'status' => fake()->randomElement(['todo', 'in_progress', 'review', 'completed']),
                    'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
                    'is_completed' => fake()->boolean(30),
                    'estimated_hours' => fake()->randomFloat(2, 1, 40),
                    'actual_hours' => fake()->randomFloat(2, 0, 50),
                ]);
            }
        }

        // Create 30 invoices (mixed statuses)
        $this->command->info('Creating 30 invoices...');
        $invoiceStatuses = ['draft', 'sent', 'viewed', 'partial', 'paid', 'overdue', 'cancelled'];
        for ($i = 0; $i < 30; $i++) {
            $customer = $customers[$i % 20];
            $subtotal = fake()->randomFloat(2, 100, 10000);
            $taxRate = 10.00;
            $taxAmount = round($subtotal * ($taxRate / 100), 2);
            $total = $subtotal + $taxAmount;
            $amountPaid = fake()->randomFloat(2, 0, $total);
            $isPaid = $amountPaid >= $total;

            Invoice::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'sales_order_id' => null,
                'invoice_number' => 'INV-' . fake()->unique()->numerify('######'),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => fake()->randomFloat(2, 0, 500),
                'total' => $total,
                'amount_paid' => $amountPaid,
                'amount_due' => $total - $amountPaid,
                'invoice_date' => fake()->date(),
                'due_date' => fake()->dateTimeBetween('now', '+30 days'),
                'paid_at' => $isPaid ? fake()->dateTimeBetween('-30 days', 'now') : null,
                'status' => fake()->randomElement($invoiceStatuses),
                'is_paid' => $isPaid,
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);
        }

        // Create 20 bills
        $this->command->info('Creating 20 bills...');
        $billStatuses = ['draft', 'received', 'partial', 'paid', 'overdue', 'cancelled'];
        for ($i = 0; $i < 20; $i++) {
            $vendor = $vendors[$i % 10];
            $subtotal = fake()->randomFloat(2, 100, 10000);
            $taxRate = 10.00;
            $taxAmount = round($subtotal * ($taxRate / 100), 2);
            $total = $subtotal + $taxAmount;
            $amountPaid = fake()->randomFloat(2, 0, $total);
            $isPaid = $amountPaid >= $total;

            Bill::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'vendor_id' => $vendor->id,
                'purchase_order_id' => null,
                'goods_receipt_id' => null,
                'bill_number' => 'BILL-' . fake()->unique()->numerify('######'),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => fake()->randomFloat(2, 0, 500),
                'total' => $total,
                'amount_paid' => $amountPaid,
                'amount_due' => $total - $amountPaid,
                'bill_date' => fake()->date(),
                'due_date' => fake()->dateTimeBetween('now', '+30 days'),
                'paid_at' => $isPaid ? fake()->dateTimeBetween('-30 days', 'now') : null,
                'status' => fake()->randomElement($billStatuses),
                'is_paid' => $isPaid,
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);
        }

        // Create 3 months payroll
        $this->command->info('Creating 3 months payroll...');
        for ($m = 2; $m >= 0; $m--) {
            $runDate = now()->subMonths($m)->startOfMonth();
            $payrollRun = PayrollRun::create([
                'id' => (string) Str::ulid(),
                'company_id' => $company->id,
                'run_date' => $runDate,
                'period_start' => $runDate->copy()->startOfMonth()->format('Y-m-d'),
                'period_end' => $runDate->copy()->endOfMonth()->format('Y-m-d'),
                'is_processed' => true,
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);

            // Create payroll entries for each employee
            foreach ($employees as $employee) {
                \App\Models\PayrollEntry::create([
                    'id' => (string) Str::ulid(),
                    'company_id' => $company->id,
                    'payroll_run_id' => $payrollRun->id,
                    'employee_id' => $employee->id,
                    'basic_salary' => $employee->salary / 12,
                    'allowances' => fake()->randomFloat(2, 0, 1000),
                    'deductions' => fake()->randomFloat(2, 0, 500),
                    'net_salary' => ($employee->salary / 12) + fake()->randomFloat(2, 0, 1000) - fake()->randomFloat(2, 0, 500),
                    'status' => 'processed',
                ]);
            }
        }

        $this->command->info('Demo data created successfully!');
    }
}
