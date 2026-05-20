<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    public function getDashboardMetrics(Company $company): array
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();
        $thisYear = now()->startOfYear();
        
        return [
            'revenue' => $this->getRevenueMetrics($company, $thisMonth, $lastMonth),
            'leads' => $this->getLeadMetrics($company, $thisMonth, $lastMonth),
            'customers' => $this->getCustomerMetrics($company),
            'invoices' => $this->getInvoiceMetrics($company, $thisMonth, $lastMonth),
            'orders' => $this->getOrderMetrics($company, $thisMonth, $lastMonth),
            'activity' => $this->getActivityMetrics($company),
        ];
    }
    
    public function getRevenueMetrics(Company $company, Carbon $thisMonth, Carbon $lastMonth): array
    {
        $revenueThisMonth = Payment::where('company_id', $company->id)
            ->where('created_at', '>=', $thisMonth)
            ->where('status', 'completed')
            ->sum('amount');
        
        $revenueLastMonth = Payment::where('company_id', $company->id)
            ->whereBetween('created_at', [$lastMonth, $thisMonth])
            ->where('status', 'completed')
            ->sum('amount');
        
        $growthPercent = $revenueLastMonth > 0 
            ? (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100 
            : 0;
        
        return [
            'this_month' => $revenueThisMonth,
            'last_month' => $revenueLastMonth,
            'growth_percent' => round($growthPercent, 1),
            'trend' => $growthPercent >= 0 ? 'up' : 'down',
        ];
    }
    
    public function getLeadMetrics(Company $company, Carbon $thisMonth, Carbon $lastMonth): array
    {
        $total = Lead::where('company_id', $company->id)->count();
        $newThisMonth = Lead::where('company_id', $company->id)
            ->where('created_at', '>=', $thisMonth)
            ->count();
        $converted = Lead::where('company_id', $company->id)
            ->whereIn('status', ['won', 'converted_to_customer'])
            ->count();
        
        return [
            'total' => $total,
            'new' => $newThisMonth,
            'converted' => $converted,
            'conversion_rate' => $total > 0 ? round(($converted / $total) * 100, 1) : 0,
        ];
    }
    
    public function getCustomerMetrics(Company $company): array
    {
        $total = Customer::where('company_id', $company->id)->count();
        $active = Customer::where('company_id', $company->id)
            ->where('status', 'active')
            ->count();
        
        $customersWithOrders = DB::table('customers')
            ->join('sales_orders', 'customers.id', '=', 'sales_orders.customer_id')
            ->where('customers.company_id', $company->id)
            ->distinct('customers.id')
            ->count('customers.id');
        
        $repeatRate = $total > 0 ? round(($customersWithOrders / $total) * 100, 1) : 0;
        
        return [
            'total' => $total,
            'active' => $active,
            'repeat_customers' => $customersWithOrders,
            'repeat_rate' => $repeatRate,
        ];
    }
    
    public function getInvoiceMetrics(Company $company, Carbon $thisMonth, Carbon $lastMonth): array
    {
        $total = Invoice::where('company_id', $company->id)->count();
        $paid = Invoice::where('company_id', $company->id)
            ->where('status', 'paid')
            ->count();
        $pending = Invoice::where('company_id', $company->id)
            ->whereIn('status', ['sent', 'overdue'])
            ->count();
        
        $totalAmount = Invoice::where('company_id', $company->id)
            ->sum('total');
        $paidAmount = Invoice::where('company_id', $company->id)
            ->where('status', 'paid')
            ->sum('total');
        
        return [
            'total' => $total,
            'paid' => $paid,
            'pending' => $pending,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'collection_rate' => $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 1) : 0,
        ];
    }
    
    public function getOrderMetrics(Company $company, Carbon $thisMonth, Carbon $lastMonth): array
    {
        $total = SalesOrder::where('company_id', $company->id)->count();
        $completed = SalesOrder::where('company_id', $company->id)
            ->where('status', 'completed')
            ->count();
        
        $totalAmount = SalesOrder::where('company_id', $company->id)
            ->sum('total');
        
        return [
            'total' => $total,
            'completed' => $completed,
            'total_amount' => $totalAmount,
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
        ];
    }
    
    public function getActivityMetrics(Company $company): array
    {
        $recentActivity = DB::table('activity_log')
            ->where('company_id', $company->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
        
        return [
            'recent_actions_24h' => $recentActivity,
        ];
    }
    
    public function getRevenueChart(Company $company, string $period = '12m'): array
    {
        $query = Payment::where('company_id', $company->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12));
        
        $data = $query->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(amount) as total')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();
        
        return [
            'labels' => $data->pluck('date'),
            'values' => $data->pluck('total'),
        ];
    }
    
    public function getFunnelData(Company $company): array
    {
        $leads = Lead::where('company_id', $company->id)->count();
        $qualified = Lead::where('company_id', $company->id)
            ->whereIn('status', ['qualified', 'proposal'])
            ->count();
        $proposals = Lead::where('company_id', $company->id)
            ->where('status', 'proposal')
            ->count();
        $won = Lead::where('company_id', $company->id)
            ->where('status', 'won')
            ->count();
        
        return [
            'labels' => ['Leads', 'Qualified', 'Proposal', 'Won'],
            'values' => [$leads, $qualified, $proposals, $won],
        ];
    }
    
    public function getTopCustomers(Company $company, int $limit = 10): array
    {
        return DB::table('customers')
            ->join('invoices', 'customers.id', '=', 'invoices.customer_id')
            ->where('customers.company_id', $company->id)
            ->select(
                'customers.id',
                'customers.name',
                DB::raw('SUM(invoices.total) as total_revenue'),
                DB::raw('COUNT(invoices.id) as invoice_count')
            )
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get()
            ->toArray();
    }
    
    public function getTopProducts(Company $company, int $limit = 10): array
    {
        return DB::table('products')
            ->leftJoin('invoice_items', 'products.id', '=', 'invoice_items.product_id')
            ->leftJoin('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->where('products.company_id', $company->id)
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(invoice_items.quantity) as units_sold'),
                DB::raw('SUM(invoice_items.total) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get()
            ->toArray();
    }
    
    public function getSalesByDateRange(Company $company, Carbon $start, Carbon $end): array
    {
        $data = Payment::where('company_id', $company->id)
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return $data->toArray();
    }
    
    public function getComparisonPeriods(Company $company): array
    {
        $thisWeek = now()->startOfWeek();
        $lastWeek = now()->subWeek()->startOfWeek();
        $twoWeeksAgo = now()->subWeeks(2)->startOfWeek();
        
        $thisWeekRevenue = Payment::where('company_id', $company->id)
            ->whereBetween('created_at', [$thisWeek, now()])
            ->sum('amount');
        
        $lastWeekRevenue = Payment::where('company_id', $company->id)
            ->whereBetween('created_at', [$lastWeek, $thisWeek])
            ->sum('amount');
        
        return [
            'this_week' => $thisWeekRevenue,
            'last_week' => $lastWeekRevenue,
            'growth' => $lastWeekRevenue > 0 
                ? round((($thisWeekRevenue - $lastWeekRevenue) / $lastWeekRevenue) * 100, 1) 
                : 0,
        ];
    }
}