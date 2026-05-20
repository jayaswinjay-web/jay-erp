<div class="bg-gray-50 min-h-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $greeting }}, {{ $userName }}</h1>
                @if($companyName)
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $companyName }}
                        @if($departmentName)
                            - {{ $departmentName }}
                            @if($designation) / {{ $designation }}@endif
                        @endif
                    </p>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <select wire:model.live="timePeriod" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="this_month">This Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="this_quarter">This Quarter</option>
                    <option value="this_year">This Year</option>
                </select>
                <button wire:click="$toggle('isFavorite')" class="p-2 rounded-lg border {{ $isFavorite ? 'bg-yellow-50 border-yellow-300' : 'border-gray-300' }} hover:bg-gray-50">
                    <svg class="w-5 h-5 {{ $isFavorite ? 'text-yellow-500' : 'text-gray-400' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </button>
            </div>
        </div>

        @if($isSuperAdmin)
            @include('livewire.dashboard.partials.super-admin')
        @else
            @include('livewire.dashboard.partials.company-admin')
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('livewire:navigated', () => initCharts());
document.addEventListener('DOMContentLoaded', () => initCharts());

function initCharts() {
    @if(!$isSuperAdmin && isset($charts['revenue_vs_expense']))
        const revExpenseCtx = document.getElementById('revenueVsExpenseChart');
        if (revExpenseCtx) {
            if (revExpenseCtx.chart) revExpenseCtx.chart.destroy();
            revExpenseCtx.chart = new Chart(revExpenseCtx, {
                type: 'bar',
                data: {
                    labels: @json($charts['revenue_vs_expense']['labels']),
                    datasets: [
                        {
                            label: 'Revenue',
                            data: @json($charts['revenue_vs_expense']['revenue']),
                            backgroundColor: 'rgba(79, 70, 229, 0.8)',
                            borderRadius: 4
                        },
                        {
                            label: 'Expenses',
                            data: @json($charts['revenue_vs_expense']['expenses']),
                            backgroundColor: 'rgba(239, 68, 68, 0.8)',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    @endif

    @if(!$isSuperAdmin && isset($charts['lead_pipeline']))
        const leadCtx = document.getElementById('leadPipelineChart');
        if (leadCtx) {
            if (leadCtx.chart) leadCtx.chart.destroy();
            const pipelineData = @json($charts['lead_pipeline']);
            leadCtx.chart = new Chart(leadCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(pipelineData),
                    datasets: [{
                        data: Object.values(pipelineData),
                        backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
                    }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        }
    @endif

    @if($isSuperAdmin && isset($charts['company_status']))
        const statusCtx = document.getElementById('companyStatusChart');
        if (statusCtx) {
            if (statusCtx.chart) statusCtx.chart.destroy();
            statusCtx.chart = new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: @json($charts['company_status']['labels']),
                    datasets: [{
                        data: @json($charts['company_status']['data']),
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#6366f1']
                    }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        }
    @endif

    @if($isSuperAdmin && isset($charts['new_companies']))
        const newCtx = document.getElementById('newCompaniesChart');
        if (newCtx) {
            if (newCtx.chart) newCtx.chart.destroy();
            newCtx.chart = new Chart(newCtx, {
                type: 'line',
                data: {
                    labels: @json($charts['new_companies']['labels']),
                    datasets: [{
                        label: 'New Companies',
                        data: @json($charts['new_companies']['data']),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });
        }
    @endif
}
</script>
@endpush
