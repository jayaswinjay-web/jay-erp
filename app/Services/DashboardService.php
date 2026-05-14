<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Bill;
use App\Models\Lead;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Product;
use App\Models\Task;
use App\Models\Payment;
use App\Models\User;
use App\Models\BankAccount;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    // ========== SUPER ADMIN DASHBOARD ==========
    public function getSuperAdminMetrics(): array
    {
        return [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'trial_companies' => Company::where('status', 'trial')->count(),
            'suspended_companies' => Company::where('status', 'suspended')->count(),
            'total_users' => User::count(),
            'total_revenue' => $this->getTotalSystemRevenue(),
            'monthly_growth' => $this->getSystemGrowth(),
            'new_this_month' => Company::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];
    }

    public function getSystemGrowth(): float
    {
        $thisMonth = Invoice::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $lastMonth = Invoice::where('status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');

        if ($lastMonth == 0) return 0;
        return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2);
    }

    public function getTotalSystemRevenue(): float
    {
        return (float) Invoice::where('status', 'paid')->sum('total');
    }

    public function getCompanyStatusChart(): array
    {
        $data = Company::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'labels' => $data->pluck('status')->toArray(),
            'data' => $data->pluck('count')->toArray(),
        ];
    }

    public function getNewCompaniesChart(): array
    {
        $data = Company::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'labels' => $data->pluck('month')->toArray(),
            'data' => $data->pluck('count')->toArray(),
        ];
    }

    // ========== COMPANY DASHBOARD ==========
    public function getKpis(Company $company): array
    {
        $aIPredictionService = app(AIPredictionService::class);
        
        return [
            'total_revenue' => $this->getCompanyRevenue($company),
            'total_expenses' => $this->getCompanyExpenses($company),
            'net_profit' => $this->getCompanyNetProfit($company),
            'outstanding' => $this->getOutstanding($company),
            'cash_in_hand' => $this->getCashInHand($company),
            'total_customers' => Customer::byCompany($company->id)->count(),
            'total_vendors' => Vendor::byCompany($company->id)->count(),
            'active_projects' => Project::byCompany($company->id)->where('status', 'in_progress')->count(),
            'pending_tasks' => Task::byCompany($company->id)->where('status', 'pending')->count(),
            'low_stock_items' => 0, // TODO: Implement when stocks table is properly set up
            'receivables_summary' => $this->getReceivablesSummary($company),
            'payables_summary' => $this->getPayablesSummary($company),
            'cash_position' => $this->getCashPosition($company),
            'performance_indicators' => $this->getPerformanceIndicators($company),
            'top_trends' => $this->getTopTrends($company),
            'ai_insights' => $aIPredictionService->getPredictiveInsights($company),
        ];
    }

    public function getRevenueVsExpense(Company $company, $months = 6): array
    {
        $revenue = [];
        $expenses = [];
        $labels = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $revenue[] = Invoice::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');

            $expenses[] = Bill::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
        }

        return ['labels' => $labels, 'revenue' => $revenue, 'expenses' => $expenses];
    }

    public function getTopCustomers(Company $company, $limit = 5): array
    {
        return DB::table('invoices')
            ->join('customers', 'invoices.customer_id', '=', 'customers.id')
            ->select('customers.company_name as name', DB::raw('SUM(invoices.total) as total_revenue'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'paid')
            ->groupBy('customers.id', 'customers.company_name')
            ->orderBy('total_revenue', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getTopProducts(Company $company, $limit = 5): array
    {
        return DB::table('invoice_items')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->select('products.name', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'paid')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getLeadPipeline(Company $company): array
    {
        return Lead::byCompany($company->id)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getInvoiceStatusSummary(Company $company): array
    {
        return Invoice::byCompany($company->id)
            ->select('status', DB::raw('count(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('status')
            ->get()
            ->toArray();
    }

    public function getProjectSummary(Company $company): array
    {
        return Project::byCompany($company->id)
            ->select('status', DB::raw('count(*) as count'), DB::raw('SUM(budget) as total_budget'))
            ->groupBy('status')
            ->get()
            ->toArray();
    }

    public function getRecentInvoices(Company $company, $limit = 5): array
    {
        return Invoice::byCompany($company->id)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getPendingBills(Company $company, $limit = 5): array
    {
        return Bill::byCompany($company->id)
            ->with('vendor')
            ->where('status', 'received')
            ->orderBy('due_date', 'asc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    private function getCompanyRevenue(Company $company): float
    {
        return (float) Invoice::byCompany($company->id)->where('status', 'paid')->sum('total');
    }

    private function getCompanyExpenses(Company $company): float
    {
        return (float) Bill::byCompany($company->id)->where('status', 'paid')->sum('total');
    }

    private function getCompanyNetProfit(Company $company): float
    {
        return $this->getCompanyRevenue($company) - $this->getCompanyExpenses($company);
    }

    private function getOutstanding(Company $company): float
    {
        return (float) Invoice::byCompany($company->id)->whereIn('status', ['sent', 'overdue'])->sum('balance_due');
    }

    private function getCashInHand(Company $company): float
    {
        return (float) DB::table('bank_accounts')
            ->where('company_id', $company->id)
            ->sum('balance');
    }

    public function getReceivablesSummary(Company $company): array
    {
        $receivables = Invoice::byCompany($company->id)
            ->select('status', DB::raw('count(*) as count'), DB::raw('sum(balance_due) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'current' => $receivables->get('sent', (object)['total' => 0])->total ?? 0,
            'overdue' => $receivables->get('overdue', (object)['total' => 0])->total ?? 0,
            'total' => $receivables->sum('total'),
        ];
    }

    public function getPayablesSummary(Company $company): array
    {
        $payables = Bill::byCompany($company->id)
            ->select('status', DB::raw('count(*) as count'), DB::raw('sum(total) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'current' => $payables->get('received', (object)['total' => 0])->total ?? 0,
            'overdue' => $payables->get('overdue', (object)['total' => 0])->total ?? 0,
            'total' => $payables->sum('total'),
        ];
    }

    public function getCashPosition(Company $company): array
    {
        return BankAccount::where('company_id', $company->id)
            ->where('status', 'active')
            ->get()
            ->toArray();
    }

    public function getPerformanceIndicators(Company $company): array
    {
        $totalCustomers = Customer::byCompany($company->id)->count();
        $totalRevenue = $this->getCompanyRevenue($company);
        $avgRevenuePerCustomer = $totalCustomers > 0 ? $totalRevenue / $totalCustomers : 0;

        $totalStockItems = Product::byCompany($company->id)->count();
        
        // Days Sales Outstanding (DSO) = (Receivables / Total Credit Sales) * Number of Days
        $outstanding = $this->getOutstanding($company);
        $monthlyRevenue = Invoice::byCompany($company->id)
            ->where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('total');
        $dso = $monthlyRevenue > 0 ? ($outstanding / $monthlyRevenue) * 30 : 0;

        return [
            'total_revenue' => $totalRevenue,
            'avg_revenue_per_customer' => $avgRevenuePerCustomer,
            'total_stock_items' => $totalStockItems,
            'dso' => round($dso, 1),
        ];
    }

    public function getTopTrends(Company $company): array
    {
        $topOverdueCustomers = DB::table('invoices')
            ->join('customers', 'invoices.customer_id', '=', 'customers.id')
            ->select('customers.company_name as name', DB::raw('sum(invoices.balance_due) as overdue_amount'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'overdue')
            ->groupBy('customers.id', 'customers.company_name')
            ->orderBy('overdue_amount', 'desc')
            ->limit(5)
            ->get()
            ->toArray();

        $bestSellingItems = DB::table('invoice_items')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->select('products.name', DB::raw('sum(invoice_items.quantity) as total_sold'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'paid')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get()
            ->toArray();

        $topCustomers = $this->getTopCustomers($company, 5);
        $topVendors = DB::table('bills')
            ->join('vendors', 'bills.vendor_id', '=', 'vendors.id')
            ->select('vendors.company_name as name', DB::raw('sum(bills.total) as total_paid'))
            ->where('bills.company_id', $company->id)
            ->where('bills.status', 'paid')
            ->groupBy('vendors.id', 'vendors.company_name')
            ->orderBy('total_paid', 'desc')
            ->limit(5)
            ->get()
            ->toArray();

        return [
            'overdue_customers' => $topOverdueCustomers,
            'best_selling_items' => $bestSellingItems,
            'top_customers' => $topCustomers,
            'top_vendors' => $topVendors,
        ];
    }
}
