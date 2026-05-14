<?php

namespace App\Services;

use Illuminate\Support\Str;

class AnnaAiChartEngine
{
    protected array $chartTypes = ['bar', 'line', 'pie', 'doughnut', 'radar', 'polarArea', 'horizontalBar'];

    protected array $colorPalettes = [
        ['#0F4C81', '#2E86AB', '#A23B72', '#F18F01', '#C73E1D', '#6BCB77', '#4D96FF', '#FF6B6B'],
        ['#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e', '#ef4444', '#f97316'],
        ['#10b981', '#14b8a6', '#06b6d4', '#0ea5e9', '#3b82f6', '#6366f1', '#8b5cf6', '#a855f7'],
    ];

    public function handleChartRequest(string $message): ?array
    {
        $lower = strtolower($message);

        if (!$this->isChartRequest($lower)) {
            return null;
        }

        $chartConfig = $this->parseChartRequest($message);

        if (!$chartConfig) {
            return null;
        }

        $chartData = $this->generateChartData($chartConfig);

        if (!$chartData) {
            return [
                'content' => "I couldn't generate that chart. Please provide more specific details about what data you'd like to visualize.",
                'metadata' => ['type' => 'chart_error'],
            ];
        }

        return [
            'content' => $chartConfig['description'] ?? "Here's the chart you requested:\n\n**{$chartConfig['title']}**",
            'chart_data' => $chartData,
            'metadata' => ['type' => 'chart', 'chart_type' => $chartConfig['type']],
        ];
    }

    protected function isChartRequest(string $message): bool
    {
        $chartKeywords = ['chart', 'graph', 'visualize', 'visualization', 'plot', 'diagram',
            'show me a', 'display', 'dashboard', 'trend line', 'bar chart', 'pie chart',
            'line graph', 'breakdown', 'distribution'];

        foreach ($chartKeywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }
        return false;
    }

    protected function parseChartRequest(string $message): ?array
    {
        $lower = strtolower($message);

        $type = $this->detectChartType($lower);

        if (str_contains($lower, 'revenue') && str_contains($lower, 'month')) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Monthly Revenue',
                'description' => "Here's your monthly revenue chart:",
                'data_source' => 'monthly_revenue',
                'x_label' => 'Month',
                'y_label' => 'Revenue ($)',
            ];
        }

        if (str_contains($lower, 'expense') && str_contains($lower, 'month')) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Monthly Expenses',
                'description' => "Here's your monthly expenses chart:",
                'data_source' => 'monthly_expenses',
                'x_label' => 'Month',
                'y_label' => 'Expenses ($)',
            ];
        }

        if ((str_contains($lower, 'revenue') || str_contains($lower, 'sales')) && str_contains($lower, 'expense')) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Revenue vs Expenses',
                'description' => "Here's the revenue vs expenses comparison:",
                'data_source' => 'revenue_vs_expense',
                'x_label' => 'Month',
                'y_label' => 'Amount ($)',
            ];
        }

        if (str_contains($lower, 'lead') || str_contains($lower, 'pipeline') || str_contains($lower, 'status')) {
            return [
                'type' => $type ?: 'doughnut',
                'title' => 'Lead Pipeline',
                'description' => "Here's the lead pipeline breakdown:",
                'data_source' => 'lead_pipeline',
                'x_label' => 'Status',
                'y_label' => 'Count',
            ];
        }

        if (str_contains($lower, 'invoice') && (str_contains($lower, 'status') || str_contains($lower, 'breakdown'))) {
            return [
                'type' => $type ?: 'pie',
                'title' => 'Invoice Status Breakdown',
                'description' => "Here's the invoice status breakdown:",
                'data_source' => 'invoice_status',
                'x_label' => 'Status',
                'y_label' => 'Count',
            ];
        }

        if (str_contains($lower, 'customer') && (str_contains($lower, 'top') || str_contains($lower, 'best'))) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Top Customers by Revenue',
                'description' => "Here are your top customers:",
                'data_source' => 'top_customers',
                'x_label' => 'Customer',
                'y_label' => 'Revenue ($)',
            ];
        }

        if (str_contains($lower, 'product') && (str_contains($lower, 'top') || str_contains($lower, 'best') || str_contains($lower, 'sales'))) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Top Products by Sales',
                'description' => "Here are your top products:",
                'data_source' => 'top_products',
                'x_label' => 'Product',
                'y_label' => 'Quantity Sold',
            ];
        }

        if (str_contains($lower, 'project') && (str_contains($lower, 'status') || str_contains($lower, 'progress'))) {
            return [
                'type' => $type ?: 'doughnut',
                'title' => 'Project Status',
                'description' => "Here's the project status overview:",
                'data_source' => 'project_status',
                'x_label' => 'Status',
                'y_label' => 'Count',
            ];
        }

        if (str_contains($lower, 'payment') || str_contains($lower, 'collection')) {
            return [
                'type' => $type ?: 'line',
                'title' => 'Payment Collection Trend',
                'description' => "Here's the payment collection trend:",
                'data_source' => 'payment_trend',
                'x_label' => 'Month',
                'y_label' => 'Amount ($)',
            ];
        }

        if (str_contains($lower, 'vendor') || str_contains($lower, 'supplier')) {
            return [
                'type' => $type ?: 'bar',
                'title' => 'Top Vendors by Spend',
                'description' => "Here are your top vendors:",
                'data_source' => 'top_vendors',
                'x_label' => 'Vendor',
                'y_label' => 'Amount Spent ($)',
            ];
        }

        if (str_contains($lower, 'cash flow')) {
            return [
                'type' => $type ?: 'line',
                'title' => 'Cash Flow Trend',
                'description' => "Here's the cash flow trend:",
                'data_source' => 'cash_flow',
                'x_label' => 'Month',
                'y_label' => 'Amount ($)',
            ];
        }

        if (str_contains($lower, 'profit')) {
            return [
                'type' => $type ?: 'line',
                'title' => 'Profit Trend',
                'description' => "Here's the profit trend:",
                'data_source' => 'profit_trend',
                'x_label' => 'Month',
                'y_label' => 'Profit ($)',
            ];
        }

        return null;
    }

    protected function detectChartType(string $message): ?string
    {
        if (str_contains($message, 'bar')) return 'bar';
        if (str_contains($message, 'line') || str_contains($message, 'trend')) return 'line';
        if (str_contains($message, 'pie')) return 'pie';
        if (str_contains($message, 'doughnut') || str_contains($message, 'donut')) return 'doughnut';
        if (str_contains($message, 'radar')) return 'radar';
        return null;
    }

    protected function generateChartData(array $config): ?array
    {
        $dataSource = $config['data_source'] ?? null;
        if (!$dataSource) return null;

        $company = $this->getCurrentCompany();
        if (!$company) return null;

        switch ($dataSource) {
            case 'monthly_revenue':
                return $this->getMonthlyRevenueChart($company, $config);
            case 'monthly_expenses':
                return $this->getMonthlyExpensesChart($company, $config);
            case 'revenue_vs_expense':
                return $this->getRevenueVsExpenseChart($company, $config);
            case 'lead_pipeline':
                return $this->getLeadPipelineChart($company, $config);
            case 'invoice_status':
                return $this->getInvoiceStatusChart($company, $config);
            case 'top_customers':
                return $this->getTopCustomersChart($company, $config);
            case 'top_products':
                return $this->getTopProductsChart($company, $config);
            case 'project_status':
                return $this->getProjectStatusChart($company, $config);
            case 'payment_trend':
                return $this->getPaymentTrendChart($company, $config);
            case 'top_vendors':
                return $this->getTopVendorsChart($company, $config);
            case 'cash_flow':
                return $this->getCashFlowChart($company, $config);
            case 'profit_trend':
                return $this->getProfitTrendChart($company, $config);
            default:
                return null;
        }
    }

    protected function getCurrentCompany()
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            return \App\Models\Company::find($companyId);
        }
        if (auth()->check()) {
            return auth()->user()->companies->first();
        }
        return null;
    }

    protected function getColors(int $count): array
    {
        $palette = $this->colorPalettes[array_rand($this->colorPalettes)];
        return array_slice($palette, 0, $count);
    }

    protected function getMonthlyRevenueChart($company, $config): array
    {
        $data = $this->getMonthlyData($company, 'invoices', 'paid', 6);
        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $data['labels'],
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $data['values'],
                    'backgroundColor' => $this->getColors(count($data['labels'])),
                    'borderRadius' => 4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getMonthlyExpensesChart($company, $config): array
    {
        $data = $this->getMonthlyData($company, 'bills', 'paid', 6);
        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $data['labels'],
            'datasets' => [
                [
                    'label' => 'Expenses',
                    'data' => $data['values'],
                    'backgroundColor' => '#ef4444',
                    'borderRadius' => 4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getRevenueVsExpenseChart($company, $config): array
    {
        $labels = [];
        $revenue = [];
        $expenses = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $revenue[] = (float) \App\Models\Invoice::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');

            $expenses[] = (float) \App\Models\Bill::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
        }

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $revenue,
                    'backgroundColor' => '#10b981',
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'Expenses',
                    'data' => $expenses,
                    'backgroundColor' => '#ef4444',
                    'borderRadius' => 4,
                ],
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getLeadPipelineChart($company, $config): array
    {
        $leads = \App\Models\Lead::byCompany($company->id)
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $leads->pluck('status')->toArray(),
            'datasets' => [
                [
                    'data' => $leads->pluck('count')->toArray(),
                    'backgroundColor' => $this->getColors($leads->count()),
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'bottom']],
            ],
        ];
    }

    protected function getInvoiceStatusChart($company, $config): array
    {
        $statuses = \App\Models\Invoice::byCompany($company->id)
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $statuses->pluck('status')->toArray(),
            'datasets' => [
                [
                    'data' => $statuses->pluck('count')->toArray(),
                    'backgroundColor' => $this->getColors($statuses->count()),
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'bottom']],
            ],
        ];
    }

    protected function getTopCustomersChart($company, $config): array
    {
        $customers = \Illuminate\Support\Facades\DB::table('invoices')
            ->join('customers', 'invoices.customer_id', '=', 'customers.id')
            ->select('customers.company_name as name', \Illuminate\Support\Facades\DB::raw('SUM(invoices.total) as total'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'paid')
            ->groupBy('customers.id', 'customers.company_name')
            ->orderBy('total', 'desc')
            ->limit(8)
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $customers->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $customers->pluck('total')->toArray(),
                    'backgroundColor' => $this->getColors($customers->count()),
                    'borderRadius' => 4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getTopProductsChart($company, $config): array
    {
        $products = \Illuminate\Support\Facades\DB::table('invoice_items')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->select('products.name', \Illuminate\Support\Facades\DB::raw('SUM(invoice_items.quantity) as total'))
            ->where('invoices.company_id', $company->id)
            ->where('invoices.status', 'paid')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total', 'desc')
            ->limit(8)
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $products->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Quantity Sold',
                    'data' => $products->pluck('total')->toArray(),
                    'backgroundColor' => $this->getColors($products->count()),
                    'borderRadius' => 4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getProjectStatusChart($company, $config): array
    {
        $projects = \App\Models\Project::byCompany($company->id)
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $projects->pluck('status')->toArray(),
            'datasets' => [
                [
                    'data' => $projects->pluck('count')->toArray(),
                    'backgroundColor' => $this->getColors($projects->count()),
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'bottom']],
            ],
        ];
    }

    protected function getPaymentTrendChart($company, $config): array
    {
        $data = $this->getMonthlyData($company, 'invoices', 'paid', 6);
        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $data['labels'],
            'datasets' => [
                [
                    'label' => 'Payments',
                    'data' => $data['values'],
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getTopVendorsChart($company, $config): array
    {
        $vendors = \Illuminate\Support\Facades\DB::table('bills')
            ->join('vendors', 'bills.vendor_id', '=', 'vendors.id')
            ->select('vendors.company_name as name', \Illuminate\Support\Facades\DB::raw('SUM(bills.total) as total'))
            ->where('bills.company_id', $company->id)
            ->where('bills.status', 'paid')
            ->groupBy('vendors.id', 'vendors.company_name')
            ->orderBy('total', 'desc')
            ->limit(8)
            ->get();

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $vendors->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Amount Spent',
                    'data' => $vendors->pluck('total')->toArray(),
                    'backgroundColor' => $this->getColors($vendors->count()),
                    'borderRadius' => 4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getCashFlowChart($company, $config): array
    {
        $labels = [];
        $inflow = [];
        $outflow = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $inflow[] = (float) \App\Models\Invoice::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');

            $outflow[] = (float) \App\Models\Bill::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
        }

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Inflow',
                    'data' => $inflow,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Outflow',
                    'data' => $outflow,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => true]],
            ],
        ];
    }

    protected function getProfitTrendChart($company, $config): array
    {
        $labels = [];
        $profit = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $revenue = (float) \App\Models\Invoice::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');

            $expenses = (float) \App\Models\Bill::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');

            $profit[] = $revenue - $expenses;
        }

        return [
            'type' => $config['type'],
            'title' => $config['title'],
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Profit',
                    'data' => $profit,
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ]
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['position' => 'top']],
                'scales' => ['y' => ['beginAtZero' => false]],
            ],
        ];
    }

    protected function getMonthlyData($company, string $table, string $status, int $months): array
    {
        $labels = [];
        $values = [];
        $model = $table === 'invoices' ? \App\Models\Invoice::class : \App\Models\Bill::class;

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $values[] = (float) $model::byCompany($company->id)
                ->where('status', $status)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function getAvailableChartTypes(): array
    {
        return $this->chartTypes;
    }

    public function getAvailableDataSources(): array
    {
        return [
            'monthly_revenue' => 'Monthly Revenue',
            'monthly_expenses' => 'Monthly Expenses',
            'revenue_vs_expense' => 'Revenue vs Expenses',
            'lead_pipeline' => 'Lead Pipeline',
            'invoice_status' => 'Invoice Status',
            'top_customers' => 'Top Customers',
            'top_products' => 'Top Products',
            'project_status' => 'Project Status',
            'payment_trend' => 'Payment Trend',
            'top_vendors' => 'Top Vendors',
            'cash_flow' => 'Cash Flow',
            'profit_trend' => 'Profit Trend',
        ];
    }
}
