<div>
    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Revenue</p>
            <p class="text-xl font-bold text-gray-900 mt-1">${{ number_format($kpis['total_revenue'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Expenses</p>
            <p class="text-xl font-bold text-red-600 mt-1">${{ number_format($kpis['total_expenses'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Net Profit</p>
            <p class="text-xl font-bold {{ ($kpis['net_profit'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                ${{ number_format($kpis['net_profit'] ?? 0, 2) }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Outstanding</p>
            <p class="text-xl font-bold text-amber-600 mt-1">${{ number_format($kpis['outstanding'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Cash in Hand</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">${{ number_format($kpis['cash_in_hand'] ?? 0, 2) }}</p>
        </div>
    </div>

    {{-- Second Row KPIs --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-indigo-600">{{ $kpis['total_customers'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Customers</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-orange-600">{{ $kpis['total_vendors'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Vendors</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-cyan-600">{{ $kpis['active_projects'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Projects</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-rose-600">{{ $kpis['pending_tasks'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Pending Tasks</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-pink-600">{{ $kpis['low_stock_items'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Low Stock</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        {{-- Revenue vs Expense Chart --}}
        @if(isset($charts['revenue_vs_expense']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue vs Expenses</h3>
                <div class="h-64">
                    <canvas id="revenueVsExpenseChart"></canvas>
                </div>
            </div>
        @endif

        {{-- Lead Pipeline Chart --}}
        @if(isset($charts['lead_pipeline']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Lead Pipeline</h3>
                <div class="h-64">
                    <canvas id="leadPipelineChart"></canvas>
                </div>
            </div>
        @endif
    </div>

    {{-- Invoice Status & Receivables/Payables --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        @if(isset($charts['invoice_status']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Status</h3>
                <div class="space-y-3">
                    @foreach($charts['invoice_status'] as $inv)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full
                                    {{ $inv['status'] === 'paid' ? 'bg-green-500' : '' }}
                                    {{ $inv['status'] === 'sent' ? 'bg-blue-500' : '' }}
                                    {{ $inv['status'] === 'overdue' ? 'bg-red-500' : '' }}
                                    {{ $inv['status'] === 'draft' ? 'bg-gray-400' : '' }}">
                                </span>
                                <span class="text-sm text-gray-700 capitalize">{{ $inv['status'] }}</span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ $inv['count'] ?? 0 }}</p>
                                <p class="text-xs text-gray-500">${{ number_format($inv['total'] ?? 0, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Receivables & Payables</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2">Receivables</p>
                    @php $receivables = $kpis['receivables_summary'] ?? []; @endphp
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-500">Current: <span class="font-semibold text-gray-900">${{ number_format($receivables['current'] ?? 0, 2) }}</span></span>
                        <span class="text-red-500">Overdue: <span class="font-semibold">${{ number_format($receivables['overdue'] ?? 0, 2) }}</span></span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">Total: ${{ number_format($receivables['total'] ?? 0, 2) }}</p>
                </div>
                <div class="border-t pt-4">
                    <p class="text-sm font-medium text-gray-600 mb-2">Payables</p>
                    @php $payables = $kpis['payables_summary'] ?? []; @endphp
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-500">Current: <span class="font-semibold text-gray-900">${{ number_format($payables['current'] ?? 0, 2) }}</span></span>
                        <span class="text-red-500">Overdue: <span class="font-semibold">${{ number_format($payables['overdue'] ?? 0, 2) }}</span></span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">Total: ${{ number_format($payables['total'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- AI Predictive Insights --}}
    @if(isset($kpis['ai_insights']) && !empty($kpis['ai_insights']))
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-200 p-5 mb-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <h3 class="text-lg font-semibold text-indigo-900">AI Predictive Insights</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($kpis['ai_insights'] as $insight)
                    <div class="bg-white/80 rounded-lg p-4">
                        <p class="text-sm font-medium text-indigo-700 mb-1">{{ $insight['title'] ?? 'Insight' }}</p>
                        <p class="text-sm text-gray-700">{{ $insight['description'] ?? '' }}</p>
                        @if(isset($insight['confidence']))
                            <p class="text-xs text-indigo-500 mt-2">Confidence: {{ $insight['confidence'] }}%</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Performance Indicators --}}
    @if(isset($kpis['performance_indicators']))
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Indicators</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php $perf = $kpis['performance_indicators']; @endphp
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">${{ number_format($perf['avg_revenue_per_customer'] ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Avg Revenue/Customer</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">{{ $perf['dso'] ?? 0 }} days</p>
                    <p class="text-xs text-gray-500 mt-1">DSO</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">{{ $perf['total_stock_items'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">Stock Items</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">${{ number_format($perf['total_revenue'] ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Total Revenue</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Bottom Row: Top Customers, Recent Invoices, Recent Activities --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @if(isset($charts['top_customers']) && !empty($charts['top_customers']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Customers</h3>
                <div class="space-y-2">
                    @foreach($charts['top_customers'] as $customer)
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                            <span class="text-sm text-gray-700">{{ $customer->name ?? 'N/A' }}</span>
                            <span class="text-sm font-semibold text-gray-900">${{ number_format($customer->total_revenue ?? 0, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(isset($charts['recent_invoices']) && !empty($charts['recent_invoices']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Invoices</h3>
                <div class="space-y-2">
                    @foreach($charts['recent_invoices'] as $invoice)
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="text-sm text-gray-700">{{ $invoice['customer']['company_name'] ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($invoice['created_at'])->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900">${{ number_format($invoice['total'] ?? 0, 2) }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    {{ $invoice['status'] === 'paid' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $invoice['status'] === 'sent' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $invoice['status'] === 'overdue' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($invoice['status']) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Leads</span>
                    <span class="text-sm font-bold text-indigo-600">{{ $leads }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Customers</span>
                    <span class="text-sm font-bold text-blue-600">{{ $customers }}</span>
                </div>
                @if(isset($charts['pending_bills']) && count($charts['pending_bills']) > 0)
                    <div class="border-t pt-3">
                        <p class="text-sm font-medium text-gray-600 mb-2">Pending Bills</p>
                        @foreach($charts['pending_bills'] as $bill)
                            <div class="flex justify-between text-sm py-1">
                                <span class="text-gray-600">{{ $bill['vendor']['company_name'] ?? 'N/A' }}</span>
                                <span class="text-amber-600 font-medium">${{ number_format($bill['total'] ?? 0, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
