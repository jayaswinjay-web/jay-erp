<div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Revenue</p>
            <p class="text-xl font-bold text-gray-900 mt-1">$<?php echo e(number_format($kpis['total_revenue'] ?? 0, 2)); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Expenses</p>
            <p class="text-xl font-bold text-red-600 mt-1">$<?php echo e(number_format($kpis['total_expenses'] ?? 0, 2)); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Net Profit</p>
            <p class="text-xl font-bold <?php echo e(($kpis['net_profit'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'); ?> mt-1">
                $<?php echo e(number_format($kpis['net_profit'] ?? 0, 2)); ?>

            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Outstanding</p>
            <p class="text-xl font-bold text-amber-600 mt-1">$<?php echo e(number_format($kpis['outstanding'] ?? 0, 2)); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Cash in Hand</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">$<?php echo e(number_format($kpis['cash_in_hand'] ?? 0, 2)); ?></p>
        </div>
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-indigo-600"><?php echo e($kpis['total_customers'] ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Customers</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-orange-600"><?php echo e($kpis['total_vendors'] ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Vendors</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-cyan-600"><?php echo e($kpis['active_projects'] ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Projects</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-rose-600"><?php echo e($kpis['pending_tasks'] ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Pending Tasks</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-3 text-center">
            <p class="text-2xl font-bold text-pink-600"><?php echo e($kpis['low_stock_items'] ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Low Stock</p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['revenue_vs_expense'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue vs Expenses</h3>
                <div class="h-64">
                    <canvas id="revenueVsExpenseChart"></canvas>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['lead_pipeline'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Lead Pipeline</h3>
                <div class="h-64">
                    <canvas id="leadPipelineChart"></canvas>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['invoice_status'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Status</h3>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $charts['invoice_status']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full
                                    <?php echo e($inv['status'] === 'paid' ? 'bg-green-500' : ''); ?>

                                    <?php echo e($inv['status'] === 'sent' ? 'bg-blue-500' : ''); ?>

                                    <?php echo e($inv['status'] === 'overdue' ? 'bg-red-500' : ''); ?>

                                    <?php echo e($inv['status'] === 'draft' ? 'bg-gray-400' : ''); ?>">
                                </span>
                                <span class="text-sm text-gray-700 capitalize"><?php echo e($inv['status']); ?></span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900"><?php echo e($inv['count'] ?? 0); ?></p>
                                <p class="text-xs text-gray-500">$<?php echo e(number_format($inv['total'] ?? 0, 2)); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Receivables & Payables</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2">Receivables</p>
                    <?php $receivables = $kpis['receivables_summary'] ?? []; ?>
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-500">Current: <span class="font-semibold text-gray-900">$<?php echo e(number_format($receivables['current'] ?? 0, 2)); ?></span></span>
                        <span class="text-red-500">Overdue: <span class="font-semibold">$<?php echo e(number_format($receivables['overdue'] ?? 0, 2)); ?></span></span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">Total: $<?php echo e(number_format($receivables['total'] ?? 0, 2)); ?></p>
                </div>
                <div class="border-t pt-4">
                    <p class="text-sm font-medium text-gray-600 mb-2">Payables</p>
                    <?php $payables = $kpis['payables_summary'] ?? []; ?>
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-500">Current: <span class="font-semibold text-gray-900">$<?php echo e(number_format($payables['current'] ?? 0, 2)); ?></span></span>
                        <span class="text-red-500">Overdue: <span class="font-semibold">$<?php echo e(number_format($payables['overdue'] ?? 0, 2)); ?></span></span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">Total: $<?php echo e(number_format($payables['total'] ?? 0, 2)); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($kpis['ai_insights']) && !empty($kpis['ai_insights'])): ?>
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-200 p-5 mb-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <h3 class="text-lg font-semibold text-indigo-900">AI Predictive Insights</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kpis['ai_insights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white/80 rounded-lg p-4">
                        <p class="text-sm font-medium text-indigo-700 mb-1"><?php echo e($insight['title'] ?? 'Insight'); ?></p>
                        <p class="text-sm text-gray-700"><?php echo e($insight['description'] ?? ''); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($insight['confidence'])): ?>
                            <p class="text-xs text-indigo-500 mt-2">Confidence: <?php echo e($insight['confidence']); ?>%</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($kpis['performance_indicators'])): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Indicators</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php $perf = $kpis['performance_indicators']; ?>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">$<?php echo e(number_format($perf['avg_revenue_per_customer'] ?? 0, 2)); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Avg Revenue/Customer</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900"><?php echo e($perf['dso'] ?? 0); ?> days</p>
                    <p class="text-xs text-gray-500 mt-1">DSO</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900"><?php echo e($perf['total_stock_items'] ?? 0); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Stock Items</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-lg font-bold text-gray-900">$<?php echo e(number_format($perf['total_revenue'] ?? 0, 2)); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Total Revenue</p>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['top_customers']) && !empty($charts['top_customers'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Customers</h3>
                <div class="space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $charts['top_customers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                            <span class="text-sm text-gray-700"><?php echo e($customer->name ?? 'N/A'); ?></span>
                            <span class="text-sm font-semibold text-gray-900">$<?php echo e(number_format($customer->total_revenue ?? 0, 2)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['recent_invoices']) && !empty($charts['recent_invoices'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Invoices</h3>
                <div class="space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $charts['recent_invoices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="text-sm text-gray-700"><?php echo e($invoice['customer']['company_name'] ?? 'N/A'); ?></p>
                                <p class="text-xs text-gray-400"><?php echo e(\Carbon\Carbon::parse($invoice['created_at'])->format('M d, Y')); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900">$<?php echo e(number_format($invoice['total'] ?? 0, 2)); ?></p>
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    <?php echo e($invoice['status'] === 'paid' ? 'bg-green-100 text-green-700' : ''); ?>

                                    <?php echo e($invoice['status'] === 'sent' ? 'bg-blue-100 text-blue-700' : ''); ?>

                                    <?php echo e($invoice['status'] === 'overdue' ? 'bg-red-100 text-red-700' : ''); ?>">
                                    <?php echo e(ucfirst($invoice['status'])); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Leads</span>
                    <span class="text-sm font-bold text-indigo-600"><?php echo e($leads); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Customers</span>
                    <span class="text-sm font-bold text-blue-600"><?php echo e($customers); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($charts['pending_bills']) && count($charts['pending_bills']) > 0): ?>
                    <div class="border-t pt-3">
                        <p class="text-sm font-medium text-gray-600 mb-2">Pending Bills</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $charts['pending_bills']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex justify-between text-sm py-1">
                                <span class="text-gray-600"><?php echo e($bill['vendor']['company_name'] ?? 'N/A'); ?></span>
                                <span class="text-amber-600 font-medium">$<?php echo e(number_format($bill['total'] ?? 0, 2)); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\jay erp\resources\views/livewire/dashboard/partials/company-admin.blade.php ENDPATH**/ ?>