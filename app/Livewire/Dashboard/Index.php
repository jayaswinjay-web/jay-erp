<?php

namespace App\Livewire\Dashboard;

use App\Models\Company;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Lead;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\Employee;
use App\Services\DashboardService;
use Livewire\Component;

class Index extends Component
{
    public $isSuperAdmin = false;
    public $companyCount = 0;
    public $userCount = 0;
    public $activeCompanies = 0;
    public $totalRevenue = 0;
    public $timePeriod = 'this_month';
    public $isFavorite = false;

    public $revenue = '$0';
    public $receivables = '$0';
    public $expenses = '$0';
    public $profit = '$0';
    public $employees = 0;
    public $projects = 0;
    public $orders = 0;
    public $lowStock = 0;
    public $leads = 0;
    public $customers = 0;
    public $vendors = 0;
    public $products = 0;

    public $recentActivities = [];
    public $recentCompanies = [];
    public $companyName = '';
    public $greeting = '';
    public $departmentName = '';
    public $designation = '';
    public $userName = '';

    public $metrics = [];
    public $kpis = [];
    public $charts = [];
    public $activeTab = 'overview';

    public function mount()
    {
        // Set defaults first - these will show even if auth fails
        $this->greeting = 'Welcome';
        $this->userName = 'User';
        $this->isSuperAdmin = false;
        
        $user = auth()->user();
        if ($user) {
            $this->userName = $user->name ?? 'User';
            $this->isSuperAdmin = $user->hasRole('Super Admin');
        }

        // Time-based greeting
        $hour = now()->hour;
        if ($hour < 12) $this->greeting = 'Good morning';
        elseif ($hour < 17) $this->greeting = 'Good afternoon';
        else $this->greeting = 'Good evening';

        if ($this->isSuperAdmin) {
            $dashboardService = app(DashboardService::class);
            $this->metrics = $dashboardService->getSuperAdminMetrics();
            $this->charts['company_status'] = $dashboardService->getCompanyStatusChart();
            $this->charts['new_companies'] = $dashboardService->getNewCompaniesChart();
            $this->recentCompanies = Company::orderBy('created_at', 'desc')->limit(5)->get();
            $this->recentActivities = [
                ['action' => 'Super Admin Dashboard', 'time' => 'You manage all companies'],
            ];
        } else {
            // Use session to get company
            $companyId = session('active_company_id');
            $company = Company::find($companyId);
            
            if ($company) {
                $this->companyName = $company->name;
                $this->userName = auth()->user()->name ?? '';
                
                // Get user's employee record for department and designation
                $employee = Employee::where('company_id', $company->id)
                    ->where('user_id', auth()->id())
                    ->first();
                if ($employee) {
                    if ($employee->department) {
                        $this->departmentName = $employee->department->name;
                    }
                    $this->designation = $employee->designation ?? '';
                }
                
                $dashboardService = app(DashboardService::class);
                $this->kpis = $dashboardService->getKpis($company);
                $this->charts['revenue_vs_expense'] = $dashboardService->getRevenueVsExpense($company);
                $this->charts['lead_pipeline'] = $dashboardService->getLeadPipeline($company);
                $this->charts['invoice_status'] = $dashboardService->getInvoiceStatusSummary($company);
                $this->charts['top_customers'] = $dashboardService->getTopCustomers($company);
                $this->charts['top_products'] = $dashboardService->getTopProducts($company);
                $this->charts['project_summary'] = $dashboardService->getProjectSummary($company);
                $this->charts['recent_invoices'] = $dashboardService->getRecentInvoices($company);
                $this->charts['pending_bills'] = $dashboardService->getPendingBills($company);
                
                $this->leads = Lead::where('company_id', $company->id)->count();
                $this->customers = \App\Models\Customer::where('company_id', $company->id)->count();
                
                $this->recentActivities = [
                    ['action' => $this->leads . ' leads', 'time' => 'Total leads in system'],
                    ['action' => $this->customers . ' customers', 'time' => 'Total customers'],
                ];
            }
        }
    }

    public function updatedTimePeriod()
    {
        // Refresh dashboard data when time period changes
        if (!$this->isSuperAdmin && $company = Company::find(session('active_company_id'))) {
            $dashboardService = app(DashboardService::class);
            $this->kpis = $dashboardService->getKpis($company);
            $this->charts['revenue_vs_expense'] = $dashboardService->getRevenueVsExpense($company);
        }
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}