<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Bill;
use App\Models\Lead;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use App\Models\Payment;
use App\Models\WorkOrder;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;

class AnnaAiDataQueryService
{
    public function handleQuery(string $message): ?array
    {
        $lower = strtolower($message);

        if ($this->isSalesQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleSalesQuery($message, $company) : null;
        }

        if ($this->isFinanceQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleFinanceQuery($message, $company) : null;
        }

        if ($this->isInventoryQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleInventoryQuery($message, $company) : null;
        }

        if ($this->isHrQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleHrQuery($message, $company) : null;
        }

        if ($this->isPurchaseQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handlePurchaseQuery($message, $company) : null;
        }

        if ($this->isProjectQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleProjectQuery($message, $company) : null;
        }

        if ($this->isManufacturingQuery($lower)) {
            $company = $this->getCurrentCompany();
            return $company ? $this->handleManufacturingQuery($message, $company) : null;
        }

        return null;
    }

    protected function getCurrentCompany(): ?Company
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            return Company::find($companyId);
        }

        if (auth()->check()) {
            return auth()->user()->companies->first();
        }

        return null;
    }

    protected function isSalesQuery(string $message): bool
    {
        $keywords = ['invoice', 'invoices', 'customer', 'customers', 'lead', 'leads', 'quote', 'quotes',
            'sales order', 'revenue', 'payment', 'payments', 'credit note', 'receivable', 'collection'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isFinanceQuery(string $message): bool
    {
        $keywords = ['profit', 'expense', 'expenses', 'budget', 'cash flow', 'journal', 'account',
            'balance sheet', 'trial balance', 'financial report', 'tax', 'cost center', 'bank'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isInventoryQuery(string $message): bool
    {
        $keywords = ['product', 'products', 'stock', 'inventory', 'warehouse', 'batch', 'lot',
            'stock level', 'low stock', 'out of stock', 'item', 'items'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isHrQuery(string $message): bool
    {
        $keywords = ['employee', 'employees', 'attendance', 'leave', 'payroll', 'department',
            'salary', 'loan', 'recruitment', 'applicant', 'job', 'timesheet'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isPurchaseQuery(string $message): bool
    {
        $keywords = ['vendor', 'vendors', 'purchase order', 'bill', 'bills', 'supplier',
            'procurement', 'purchase', 'payable'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isProjectQuery(string $message): bool
    {
        $keywords = ['project', 'projects', 'task', 'tasks', 'milestone', 'milestones',
            'timesheet', 'project status', 'project progress'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    protected function isManufacturingQuery(string $message): bool
    {
        $keywords = ['work order', 'production', 'bom', 'bill of material', 'work center',
            'quality', 'manufacturing', 'assembly'];
        foreach ($keywords as $kw) {
            if (str_contains($message, $kw)) return true;
        }
        return false;
    }

    public function handleSalesQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'how many invoices') || str_contains($lower, 'total invoices')) {
            $total = Invoice::byCompany($company->id)->count();
            $paid = Invoice::byCompany($company->id)->where('status', 'paid')->count();
            $pending = Invoice::byCompany($company->id)->where('status', 'sent')->count();
            $overdue = Invoice::byCompany($company->id)->where('status', 'overdue')->count();
            $content = "**Invoice Summary:**\n" .
                "- Total Invoices: {$total}\n" .
                "- Paid: {$paid}\n" .
                "- Pending: {$pending}\n" .
                "- Overdue: {$overdue}";
        } elseif (str_contains($lower, 'revenue') || str_contains($lower, 'total sales')) {
            $totalRevenue = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
            $thisMonth = Invoice::byCompany($company->id)->where('status', 'paid')->whereMonth('created_at', now()->month)->sum('total');
            $outstanding = Invoice::byCompany($company->id)->whereIn('status', ['sent', 'overdue'])->sum('balance_due');
            $content = "**Revenue Overview:**\n" .
                "- Total Revenue: $" . number_format($totalRevenue, 2) . "\n" .
                "- This Month: $" . number_format($thisMonth, 2) . "\n" .
                "- Outstanding: $" . number_format($outstanding, 2);
        } elseif (str_contains($lower, 'how many customers') || str_contains($lower, 'total customers')) {
            $total = Customer::byCompany($company->id)->count();
            $active = Customer::byCompany($company->id)->where('is_active', true)->count();
            $content = "**Customer Summary:**\n" .
                "- Total Customers: {$total}\n" .
                "- Active: {$active}";
        } elseif (str_contains($lower, 'how many leads') || str_contains($lower, 'lead status') || str_contains($lower, 'pipeline')) {
            $leads = Lead::byCompany($company->id)->select('status', DB::raw('count(*) as count'))->groupBy('status')->get();
            $content = "**Lead Pipeline:**\n";
            foreach ($leads as $lead) {
                $content .= "- {$lead->status}: {$lead->count}\n";
            }
        } elseif (str_contains($lower, 'top customers')) {
            $topCustomers = DB::table('invoices')
                ->join('customers', 'invoices.customer_id', '=', 'customers.id')
                ->select('customers.company_name', DB::raw('SUM(invoices.total) as total'))
                ->where('invoices.company_id', $company->id)
                ->where('invoices.status', 'paid')
                ->groupBy('customers.id', 'customers.company_name')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get();
            $content = "**Top Customers by Revenue:**\n";
            foreach ($topCustomers as $i => $c) {
                $content .= ($i + 1) . ". {$c->company_name}: $" . number_format($c->total, 2) . "\n";
            }
        } elseif (str_contains($lower, 'overdue') || str_contains($lower, 'late payment')) {
            $overdue = Invoice::byCompany($company->id)->where('status', 'overdue')->with('customer')->get();
            $total = $overdue->sum('balance_due');
            $content = "**Overdue Invoices:**\n" .
                "- Count: {$overdue->count()}\n" .
                "- Total Amount: $" . number_format($total, 2) . "\n\n";
            foreach ($overdue->take(5) as $inv) {
                $content .= "- {$inv->customer?->company_name}: $" . number_format($inv->balance_due, 2) . "\n";
            }
        } else {
            $content = $this->getSalesOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'sales_data', 'query' => $message],
        ];
    }

    public function handleFinanceQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'profit') || str_contains($lower, 'p&l') || str_contains($lower, 'profit and loss')) {
            $revenue = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
            $expenses = Bill::byCompany($company->id)->where('status', 'paid')->sum('total');
            $profit = $revenue - $expenses;
            $margin = $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0;
            $content = "**Profit & Loss Summary:**\n" .
                "- Revenue: $" . number_format($revenue, 2) . "\n" .
                "- Expenses: $" . number_format($expenses, 2) . "\n" .
                "- Net Profit: $" . number_format($profit, 2) . "\n" .
                "- Profit Margin: {$margin}%";
        } elseif (str_contains($lower, 'cash flow')) {
            $inflow = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
            $outflow = Bill::byCompany($company->id)->where('status', 'paid')->sum('total');
            $receivables = Invoice::byCompany($company->id)->whereIn('status', ['sent', 'overdue'])->sum('balance_due');
            $payables = Bill::byCompany($company->id)->whereIn('status', ['received', 'overdue'])->sum('total');
            $content = "**Cash Flow Overview:**\n" .
                "- Total Inflow: $" . number_format($inflow, 2) . "\n" .
                "- Total Outflow: $" . number_format($outflow, 2) . "\n" .
                "- Receivables: $" . number_format($receivables, 2) . "\n" .
                "- Payables: $" . number_format($payables, 2);
        } elseif (str_contains($lower, 'budget')) {
            $content = "I can help you check budget information. Please specify which budget or cost center you'd like to view.";
        } else {
            $content = $this->getFinanceOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'finance_data', 'query' => $message],
        ];
    }

    public function handleInventoryQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'how many products') || str_contains($lower, 'total products')) {
            $total = Product::byCompany($company->id)->count();
            $active = Product::byCompany($company->id)->where('is_active', true)->count();
            $content = "**Product Summary:**\n" .
                "- Total Products: {$total}\n" .
                "- Active: {$active}";
        } elseif (str_contains($lower, 'low stock') || str_contains($lower, 'out of stock')) {
            $content = "Currently checking stock levels. Please navigate to Inventory > Stock Levels for a detailed view.";
        } elseif (str_contains($lower, 'warehouse')) {
            $content = "I can help you with warehouse information. Please navigate to Inventory > Warehouses for details.";
        } else {
            $content = $this->getInventoryOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'inventory_data', 'query' => $message],
        ];
    }

    public function handleHrQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'how many employees') || str_contains($lower, 'total employees')) {
            $total = Employee::byCompany($company->id)->count();
            $content = "**Employee Summary:**\n" .
                "- Total Employees: {$total}";
        } elseif (str_contains($lower, 'attendance')) {
            $content = "I can help you check attendance records. Please navigate to HR > Attendance for details.";
        } elseif (str_contains($lower, 'leave') || str_contains($lower, 'time off')) {
            $content = "I can help you with leave management. Please navigate to HR > Leave for details.";
        } elseif (str_contains($lower, 'payroll')) {
            $content = "I can help you with payroll information. Please navigate to HR > Payroll for details.";
        } else {
            $content = $this->getHrOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'hr_data', 'query' => $message],
        ];
    }

    public function handlePurchaseQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'how many vendors') || str_contains($lower, 'total vendors')) {
            $total = Vendor::byCompany($company->id)->count();
            $content = "**Vendor Summary:**\n" .
                "- Total Vendors: {$total}";
        } elseif (str_contains($lower, 'purchase order') || str_contains($lower, 'po')) {
            $content = "I can help you with purchase orders. Please navigate to Purchase > Purchase Orders for details.";
        } elseif (str_contains($lower, 'bill') || str_contains($lower, 'payable')) {
            $totalBills = Bill::byCompany($company->id)->count();
            $paid = Bill::byCompany($company->id)->where('status', 'paid')->sum('total');
            $pending = Bill::byCompany($company->id)->where('status', 'received')->sum('total');
            $content = "**Bill Summary:**\n" .
                "- Total Bills: {$totalBills}\n" .
                "- Paid: $" . number_format($paid, 2) . "\n" .
                "- Pending: $" . number_format($pending, 2);
        } else {
            $content = $this->getPurchaseOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'purchase_data', 'query' => $message],
        ];
    }

    public function handleProjectQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'how many projects') || str_contains($lower, 'project status')) {
            $projects = Project::byCompany($company->id)->select('status', DB::raw('count(*) as count'))->groupBy('status')->get();
            $content = "**Project Summary:**\n";
            foreach ($projects as $p) {
                $content .= "- {$p->status}: {$p->count}\n";
            }
        } elseif (str_contains($lower, 'task')) {
            $pending = Task::byCompany($company->id)->where('status', 'pending')->count();
            $inProgress = Task::byCompany($company->id)->where('status', 'in_progress')->count();
            $completed = Task::byCompany($company->id)->where('status', 'completed')->count();
            $content = "**Task Summary:**\n" .
                "- Pending: {$pending}\n" .
                "- In Progress: {$inProgress}\n" .
                "- Completed: {$completed}";
        } else {
            $content = $this->getProjectOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'project_data', 'query' => $message],
        ];
    }

    public function handleManufacturingQuery(string $message, Company $company): array
    {
        $lower = strtolower($message);
        $content = '';

        if (str_contains($lower, 'work order') || str_contains($lower, 'production')) {
            $workOrders = WorkOrder::byCompany($company->id)->select('status', DB::raw('count(*) as count'))->groupBy('status')->get();
            $content = "**Work Order Summary:**\n";
            foreach ($workOrders as $wo) {
                $content .= "- {$wo->status}: {$wo->count}\n";
            }
        } else {
            $content = $this->getManufacturingOverview($company);
        }

        return [
            'content' => $content,
            'metadata' => ['type' => 'manufacturing_data', 'query' => $message],
        ];
    }

    public function handleGeneralQuery(string $message, Company $company): array
    {
        return [
            'content' => $this->getCompanyOverview($company),
            'metadata' => ['type' => 'general_data', 'query' => $message],
        ];
    }

    protected function getSalesOverview(Company $company): string
    {
        $totalInvoices = Invoice::byCompany($company->id)->count();
        $totalRevenue = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
        $totalCustomers = Customer::byCompany($company->id)->count();
        $totalLeads = Lead::byCompany($company->id)->count();

        return "**Sales Overview:**\n" .
            "- Total Invoices: {$totalInvoices}\n" .
            "- Total Revenue: $" . number_format($totalRevenue, 2) . "\n" .
            "- Total Customers: {$totalCustomers}\n" .
            "- Total Leads: {$totalLeads}\n\n" .
            "Ask me specific questions like 'What's our revenue?' or 'Show me top customers' for more details.";
    }

    protected function getFinanceOverview(Company $company): string
    {
        $revenue = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
        $expenses = Bill::byCompany($company->id)->where('status', 'paid')->sum('total');
        $profit = $revenue - $expenses;

        return "**Finance Overview:**\n" .
            "- Revenue: $" . number_format($revenue, 2) . "\n" .
            "- Expenses: $" . number_format($expenses, 2) . "\n" .
            "- Net Profit: $" . number_format($profit, 2) . "\n\n" .
            "Ask me about cash flow, budgets, or specific financial metrics.";
    }

    protected function getInventoryOverview(Company $company): string
    {
        $totalProducts = Product::byCompany($company->id)->count();
        $activeProducts = Product::byCompany($company->id)->where('is_active', true)->count();

        return "**Inventory Overview:**\n" .
            "- Total Products: {$totalProducts}\n" .
            "- Active Products: {$activeProducts}\n\n" .
            "Ask me about stock levels, specific products, or warehouse information.";
    }

    protected function getHrOverview(Company $company): string
    {
        $totalEmployees = Employee::byCompany($company->id)->count();

        return "**HR Overview:**\n" .
            "- Total Employees: {$totalEmployees}\n\n" .
            "Ask me about attendance, leave, payroll, or specific employee information.";
    }

    protected function getPurchaseOverview(Company $company): string
    {
        $totalVendors = Vendor::byCompany($company->id)->count();
        $totalBills = Bill::byCompany($company->id)->count();

        return "**Purchase Overview:**\n" .
            "- Total Vendors: {$totalVendors}\n" .
            "- Total Bills: {$totalBills}\n\n" .
            "Ask me about vendors, purchase orders, or bills.";
    }

    protected function getProjectOverview(Company $company): string
    {
        $totalProjects = Project::byCompany($company->id)->count();
        $totalTasks = Task::byCompany($company->id)->count();

        return "**Project Overview:**\n" .
            "- Total Projects: {$totalProjects}\n" .
            "- Total Tasks: {$totalTasks}\n\n" .
            "Ask me about project status, tasks, or milestones.";
    }

    protected function getManufacturingOverview(Company $company): string
    {
        return "**Manufacturing Overview:**\n" .
            "Ask me about work orders, production status, or bill of materials.";
    }

    protected function getCompanyOverview(Company $company): string
    {
        $revenue = Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
        $customers = Customer::byCompany($company->id)->count();
        $employees = Employee::byCompany($company->id)->count();
        $products = Product::byCompany($company->id)->count();

        return "**{$company->name} - Quick Overview:**\n" .
            "- Revenue: $" . number_format($revenue, 2) . "\n" .
            "- Customers: {$customers}\n" .
            "- Employees: {$employees}\n" .
            "- Products: {$products}";
    }
}
