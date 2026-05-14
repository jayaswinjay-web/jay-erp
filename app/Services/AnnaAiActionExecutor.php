<?php

namespace App\Services;

class AnnaAiActionExecutor
{
    protected array $actions = [];

    public function __construct()
    {
        $this->actions = [
            'navigate' => [
                'triggers' => ['go to', 'open', 'navigate to', 'show me', 'take me to', 'view'],
                'handler' => 'handleNavigate',
            ],
            'create_invoice' => [
                'triggers' => ['create invoice', 'new invoice', 'make invoice', 'generate invoice'],
                'handler' => 'handleCreateInvoice',
            ],
            'create_customer' => [
                'triggers' => ['create customer', 'new customer', 'add customer', 'add client'],
                'handler' => 'handleCreateCustomer',
            ],
            'create_lead' => [
                'triggers' => ['create lead', 'new lead', 'add lead'],
                'handler' => 'handleCreateLead',
            ],
            'create_vendor' => [
                'triggers' => ['create vendor', 'new vendor', 'add vendor', 'add supplier'],
                'handler' => 'handleCreateVendor',
            ],
            'create_product' => [
                'triggers' => ['create product', 'new product', 'add product', 'add item'],
                'handler' => 'handleCreateProduct',
            ],
            'create_employee' => [
                'triggers' => ['create employee', 'new employee', 'add employee', 'hire'],
                'handler' => 'handleCreateEmployee',
            ],
            'create_project' => [
                'triggers' => ['create project', 'new project', 'add project'],
                'handler' => 'handleCreateProject',
            ],
            'create_purchase_order' => [
                'triggers' => ['create purchase order', 'new po', 'new purchase order'],
                'handler' => 'handleCreatePurchaseOrder',
            ],
            'create_work_order' => [
                'triggers' => ['create work order', 'new work order', 'new production'],
                'handler' => 'handleCreateWorkOrder',
            ],
            'run_report' => [
                'triggers' => ['run report', 'generate report', 'show report', 'financial report'],
                'handler' => 'handleRunReport',
            ],
        ];
    }

    public function handleRequest(string $message): ?array
    {
        $lower = strtolower($message);

        foreach ($this->actions as $actionName => $action) {
            foreach ($action['triggers'] as $trigger) {
                if (str_contains($lower, $trigger)) {
                    $handler = $action['handler'];
                    return $this->$handler($message);
                }
            }
        }

        return null;
    }

    protected function handleNavigate(string $message): array
    {
        $lower = strtolower($message);
        $url = null;
        $description = '';

        $routes = [
            'dashboard' => ['/dashboard', 'Dashboard'],
            'invoice' => ['/sales/invoices', 'Invoices'],
            'invoices' => ['/sales/invoices', 'Invoices'],
            'customer' => ['/sales/customers', 'Customers'],
            'customers' => ['/sales/customers', 'Customers'],
            'lead' => ['/sales/leads', 'Leads'],
            'leads' => ['/sales/leads', 'Leads'],
            'quote' => ['/sales/quotes', 'Quotes'],
            'quotes' => ['/sales/quotes', 'Quotes'],
            'sales order' => ['/sales/sales-orders', 'Sales Orders'],
            'payment' => ['/sales/payments', 'Payments'],
            'payments' => ['/sales/payments', 'Payments'],
            'vendor' => ['/purchase/vendors', 'Vendors'],
            'vendors' => ['/purchase/vendors', 'Vendors'],
            'purchase order' => ['/purchase/purchase-orders', 'Purchase Orders'],
            'bill' => ['/purchase/bills', 'Bills'],
            'bills' => ['/purchase/bills', 'Bills'],
            'expense' => ['/purchase/expenses', 'Expenses'],
            'expenses' => ['/purchase/expenses', 'Expenses'],
            'product' => ['/inventory/products', 'Products'],
            'products' => ['/inventory/products', 'Products'],
            'inventory' => ['/inventory/products', 'Inventory'],
            'stock' => ['/inventory/stocks', 'Stock Levels'],
            'warehouse' => ['/inventory/warehouses', 'Warehouses'],
            'work order' => ['/manufacturing/work-orders', 'Work Orders'],
            'bom' => ['/manufacturing/bill-of-materials', 'Bill of Materials'],
            'work center' => ['/manufacturing/work-centers', 'Work Centers'],
            'quality' => ['/manufacturing/quality-checklists', 'Quality Checks'],
            'account' => ['/finance/chart-of-accounts', 'Chart of Accounts'],
            'journal' => ['/finance/journal-entries', 'Journal Entries'],
            'bank' => ['/finance/bank-accounts', 'Bank Accounts'],
            'budget' => ['/finance/budgets', 'Budgets'],
            'financial report' => ['/finance/financial-reports', 'Financial Reports'],
            'report' => ['/reports', 'Reports'],
            'employee' => ['/hr/employees', 'Employees'],
            'employees' => ['/hr/employees', 'Employees'],
            'department' => ['/hr/departments', 'Departments'],
            'attendance' => ['/hr/attendances', 'Attendance'],
            'leave' => ['/hr/leave-applications', 'Leave Applications'],
            'payroll' => ['/hr/payroll-runs', 'Payroll'],
            'loan' => ['/hr/loans', 'Loans'],
            'recruitment' => ['/hr/job-positions', 'Recruitment'],
            'project' => ['/projects', 'Projects'],
            'projects' => ['/projects', 'Projects'],
            'task' => ['/projects/tasks', 'Tasks'],
            'tasks' => ['/projects/tasks', 'Tasks'],
            'milestone' => ['/projects/milestones', 'Milestones'],
            'timesheet' => ['/projects/timesheets', 'Timesheets'],
            'document' => ['/documents', 'Documents'],
            'documents' => ['/documents', 'Documents'],
            'settings' => ['/settings', 'Settings'],
            'user' => ['/settings/users', 'Users'],
            'role' => ['/settings/roles', 'Roles'],
            'workflow' => ['/settings/workflows', 'Workflows'],
        ];

        foreach ($routes as $keyword => $routeInfo) {
            if (str_contains($lower, $keyword)) {
                $url = $routeInfo[0];
                $description = $routeInfo[1];
                break;
            }
        }

        if ($url) {
            return [
                'content' => "Navigating to **{$description}**...",
                'action_executed' => 'navigate',
                'action_result' => ['url' => $url, 'name' => $description],
                'metadata' => ['type' => 'navigation', 'url' => $url],
            ];
        }

        return [
            'content' => "I couldn't find that page. Here are pages I can navigate to:\n\n" .
                "- Dashboard, Invoices, Customers, Leads, Quotes\n" .
                "- Vendors, Purchase Orders, Bills, Expenses\n" .
                "- Products, Inventory, Stock, Warehouses\n" .
                "- Work Orders, BOM, Work Centers\n" .
                "- Accounts, Journal, Bank, Budgets, Reports\n" .
                "- Employees, Departments, Attendance, Leave, Payroll\n" .
                "- Projects, Tasks, Milestones, Timesheets\n" .
                "- Documents, Settings, Users, Roles",
            'action_executed' => 'navigate_help',
            'action_result' => null,
            'metadata' => ['type' => 'navigation_help'],
        ];
    }

    protected function handleCreateInvoice(string $message): array
    {
        return [
            'content' => "Opening the **New Invoice** form for you. Please fill in the details.",
            'action_executed' => 'create_invoice',
            'action_result' => ['url' => '/sales/invoices/create', 'name' => 'New Invoice'],
            'metadata' => ['type' => 'create_record', 'entity' => 'invoice'],
        ];
    }

    protected function handleCreateCustomer(string $message): array
    {
        return [
            'content' => "Opening the **New Customer** form for you. Please fill in the details.",
            'action_executed' => 'create_customer',
            'action_result' => ['url' => '/sales/customers/create', 'name' => 'New Customer'],
            'metadata' => ['type' => 'create_record', 'entity' => 'customer'],
        ];
    }

    protected function handleCreateLead(string $message): array
    {
        return [
            'content' => "Opening the **New Lead** form for you. Please fill in the details.",
            'action_executed' => 'create_lead',
            'action_result' => ['url' => '/sales/leads/create', 'name' => 'New Lead'],
            'metadata' => ['type' => 'create_record', 'entity' => 'lead'],
        ];
    }

    protected function handleCreateVendor(string $message): array
    {
        return [
            'content' => "Opening the **New Vendor** form for you. Please fill in the details.",
            'action_executed' => 'create_vendor',
            'action_result' => ['url' => '/purchase/vendors/create', 'name' => 'New Vendor'],
            'metadata' => ['type' => 'create_record', 'entity' => 'vendor'],
        ];
    }

    protected function handleCreateProduct(string $message): array
    {
        return [
            'content' => "Opening the **New Product** form for you. Please fill in the details.",
            'action_executed' => 'create_product',
            'action_result' => ['url' => '/inventory/products/create', 'name' => 'New Product'],
            'metadata' => ['type' => 'create_record', 'entity' => 'product'],
        ];
    }

    protected function handleCreateEmployee(string $message): array
    {
        return [
            'content' => "Opening the **New Employee** form for you. Please fill in the details.",
            'action_executed' => 'create_employee',
            'action_result' => ['url' => '/hr/employees/create', 'name' => 'New Employee'],
            'metadata' => ['type' => 'create_record', 'entity' => 'employee'],
        ];
    }

    protected function handleCreateProject(string $message): array
    {
        return [
            'content' => "Opening the **New Project** form for you. Please fill in the details.",
            'action_executed' => 'create_project',
            'action_result' => ['url' => '/projects/create', 'name' => 'New Project'],
            'metadata' => ['type' => 'create_record', 'entity' => 'project'],
        ];
    }

    protected function handleCreatePurchaseOrder(string $message): array
    {
        return [
            'content' => "Opening the **New Purchase Order** form for you. Please fill in the details.",
            'action_executed' => 'create_purchase_order',
            'action_result' => ['url' => '/purchase/purchase-orders/create', 'name' => 'New Purchase Order'],
            'metadata' => ['type' => 'create_record', 'entity' => 'purchase_order'],
        ];
    }

    protected function handleCreateWorkOrder(string $message): array
    {
        return [
            'content' => "Opening the **New Work Order** form for you. Please fill in the details.",
            'action_executed' => 'create_work_order',
            'action_result' => ['url' => '/manufacturing/work-orders/create', 'name' => 'New Work Order'],
            'metadata' => ['type' => 'create_record', 'entity' => 'work_order'],
        ];
    }

    protected function handleRunReport(string $message): array
    {
        $lower = strtolower($message);

        if (str_contains($lower, 'profit') || str_contains($lower, 'p&l')) {
            return [
                'content' => "Opening the **Profit & Loss** report.",
                'action_executed' => 'run_report',
                'action_result' => ['url' => '/finance/financial-reports/profit-loss', 'name' => 'Profit & Loss'],
                'metadata' => ['type' => 'report', 'report' => 'profit_loss'],
            ];
        }

        if (str_contains($lower, 'balance sheet')) {
            return [
                'content' => "Opening the **Balance Sheet** report.",
                'action_executed' => 'run_report',
                'action_result' => ['url' => '/finance/financial-reports/balance-sheet', 'name' => 'Balance Sheet'],
                'metadata' => ['type' => 'report', 'report' => 'balance_sheet'],
            ];
        }

        if (str_contains($lower, 'cash flow')) {
            return [
                'content' => "Opening the **Cash Flow** report.",
                'action_executed' => 'run_report',
                'action_result' => ['url' => '/finance/financial-reports/cash-flow', 'name' => 'Cash Flow'],
                'metadata' => ['type' => 'report', 'report' => 'cash_flow'],
            ];
        }

        return [
            'content' => "Opening the **Reports** page. Please select the report you'd like to view.",
            'action_executed' => 'run_report',
            'action_result' => ['url' => '/reports', 'name' => 'Reports'],
            'metadata' => ['type' => 'report', 'report' => 'general'],
        ];
    }
}
