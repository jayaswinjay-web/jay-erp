<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Bill;
use App\Models\Product;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\Project;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getAvailableReports(): array
    {
        return [
            [
                'id' => 'sales',
                'name' => 'Sales Report',
                'description' => 'Revenue, invoices, and customer analytics',
                'category' => 'Sales',
            ],
            [
                'id' => 'purchase',
                'name' => 'Purchase Report',
                'description' => 'Bills, vendors, and purchase analytics',
                'category' => 'Purchase',
            ],
            [
                'id' => 'inventory',
                'name' => 'Inventory Report',
                'description' => 'Stock levels, valuation, and low stock alerts',
                'category' => 'Inventory',
            ],
            [
                'id' => 'hr',
                'name' => 'HR Report',
                'description' => 'Employee count, payroll, and leave analytics',
                'category' => 'HR',
            ],
            [
                'id' => 'project',
                'name' => 'Project Report',
                'description' => 'Project status, expenses, and profitability',
                'category' => 'Projects',
            ],
        ];
    }

    public function generate(?Company $company, array $params = [])
    {
        if (!$company) {
            return ['error' => 'No company selected'];
        }

        $reportType = $params['report_type'] ?? 'sales';
        $filters = $params['filters'] ?? [];

        return match ($reportType) {
            'sales' => $this->generateSalesReport($company->id, $filters),
            'purchase' => $this->generatePurchaseReport($company->id, $filters),
            'inventory' => $this->generateInventoryReport($company->id, $filters),
            'hr' => $this->generateHrReport($company->id, $filters),
            'project' => $this->generateProjectReport($company->id, $filters),
            default => ['error' => 'Unknown report type'],
        };
    }

    public function exportPdf(?Company $company, array $params = [])
    {
        $data = $this->generate($company, $params);
        return $this->exportToPdf($params['report_type'] ?? 'report', $data);
    }

    public function exportExcel(?Company $company, array $params = [])
    {
        $data = $this->generate($company, $params);
        return $this->exportToExcel($params['report_type'] ?? 'report', $data);
    }

    public function generateSalesReport(string $companyId, array $filters = [])
    {
        $query = Invoice::where('company_id', $companyId)
            ->whereNotIn('status', ['void', 'draft'])
            ->with(['customer', 'items.product']);
        if (!empty($filters['start_date'])) {
            $query->where('invoice_date', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->where('invoice_date', '<=', $filters['end_date']);
        }
        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }
        $invoices = $query->get();
        $totalRevenue = $invoices->sum('total');
        $totalTax = $invoices->sum('tax_amount');
        $totalPaid = $invoices->sum('paid_amount');
        return [
            'invoices' => $invoices,
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_tax' => $totalTax,
                'total_paid' => $totalPaid,
                'balance_due' => $totalRevenue - $totalPaid,
                'invoice_count' => $invoices->count(),
            ],
        ];
    }

    public function generatePurchaseReport(string $companyId, array $filters = [])
    {
        $query = Bill::where('company_id', $companyId)
            ->with(['vendor', 'items.product']);
        if (!empty($filters['start_date'])) {
            $query->where('bill_date', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->where('bill_date', '<=', $filters['end_date']);
        }
        if (!empty($filters['vendor_id'])) {
            $query->where('vendor_id', $filters['vendor_id']);
        }
        $bills = $query->get();
        $totalPurchases = $bills->sum('total');
        return [
            'bills' => $bills,
            'summary' => [
                'total_purchases' => $totalPurchases,
                'bill_count' => $bills->count(),
            ],
        ];
    }

    public function generateInventoryReport(string $companyId, array $filters = [])
    {
        $query = Product::where('company_id', $companyId)->with('stock');
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        $products = $query->get();
        $inventoryService = app(InventoryService::class);
        $valuation = $inventoryService->getValuation($companyId);
        $lowStock = $inventoryService->getLowStockAlerts($companyId);
        return [
            'products' => $products,
            'summary' => [
                'total_products' => $products->count(),
                'total_valuation' => $valuation,
                'low_stock_count' => count($lowStock),
            ],
            'low_stock_alerts' => $lowStock,
        ];
    }

    public function generateHrReport(string $companyId, array $filters = [])
    {
        $employeeCount = Employee::where('company_id', $companyId)->where('status', 'active')->count();
        $payrollQuery = PayrollRun::where('company_id', $companyId);
        if (!empty($filters['start_date'])) {
            $payrollQuery->where('start_date', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $payrollQuery->where('end_date', '<=', $filters['end_date']);
        }
        $payrollRuns = $payrollQuery->with('entries')->get();
        $totalPayroll = $payrollRuns->sum(function ($run) {
            return $run->entries->sum('net_pay');
        });
        $leaveUtilization = \App\Models\LeaveApplication::whereHas('employee', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->where('status', 'approved')->count();
        return [
            'summary' => [
                'employee_count' => $employeeCount,
                'total_payroll' => $totalPayroll,
                'payroll_runs' => $payrollRuns->count(),
                'leave_utilization' => $leaveUtilization,
            ],
            'payroll_runs' => $payrollRuns,
        ];
    }

    public function generateProjectReport(string $companyId, array $filters = [])
    {
        $query = Project::where('company_id', $companyId);
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        $projects = $query->with(['tasks', 'expenses'])->get();
        $projectData = [];
        foreach ($projects as $project) {
            $totalExpenses = $project->expenses->sum('amount');
            $totalBilled = $project->invoices->sum('total');
            $projectData[] = [
                'project' => $project,
                'total_expenses' => $totalExpenses,
                'total_billed' => $totalBilled,
                'profitability' => $totalBilled - $totalExpenses,
                'task_count' => $project->tasks->count(),
            ];
        }
        return [
            'projects' => $projectData,
            'summary' => [
                'total_projects' => $projects->count(),
                'total_value' => $projects->sum('budget'),
                'total_expenses' => collect($projectData)->sum('total_expenses'),
                'total_revenue' => collect($projectData)->sum('total_billed'),
            ],
        ];
    }

    public function exportToExcel(string $reportType, array $data, array $headers = [])
    {
        return response()->json(['message' => 'Excel export not configured']);
    }

    public function exportToPdf(string $reportType, array $data)
    {
        return response()->json(['message' => 'PDF export not configured']);
    }
}
