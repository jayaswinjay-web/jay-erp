<div>
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Start Date</label>
                <input type="date" wire:model="startDate" class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">End Date</label>
                <input type="date" wire:model="endDate" class="input-field">
            </div>
        </div>
        <button wire:click="$refresh" class="btn-primary whitespace-nowrap mt-4 sm:mt-0">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Apply Filter
        </button>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <div class="card shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-emerald-100">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Revenue</p>
                    <p class="text-lg font-bold text-emerald-600">$<?php echo e(number_format($totalRevenue, 2)); ?></p>
                </div>
            </div>
        </div>
        <div class="card shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-red-100">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Expenses</p>
                    <p class="text-lg font-bold text-red-600">$<?php echo e(number_format($totalExpenses, 2)); ?></p>
                </div>
            </div>
        </div>
        <div class="card shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg <?php echo e($netProfit >= 0 ? 'bg-blue-100' : 'bg-red-100'); ?>">
                    <svg class="w-5 h-5 <?php echo e($netProfit >= 0 ? 'text-blue-600' : 'text-red-600'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Net Profit</p>
                    <p class="text-lg font-bold <?php echo e($netProfit >= 0 ? 'text-blue-600' : 'text-red-600'); ?>">
                        <?php echo e($netProfit >= 0 ? '+' : ''); ?>$<?php echo e(number_format($netProfit, 2)); ?>

                    </p>
                </div>
            </div>
        </div>
        <div class="card shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-amber-100">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Outstanding</p>
                    <p class="text-lg font-bold text-amber-600">$<?php echo e(number_format($outstandingReceivables + $outstandingPayables, 2)); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
        <div class="card shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                <h3 class="text-sm font-semibold text-slate-900">Revenue Breakdown</h3>
            </div>
            <table class="w-full">
                <tbody>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm text-slate-600">Total Invoices</td>
                        <td class="px-3 py-2 text-sm font-medium text-slate-900 text-right">$<?php echo e(number_format($totalRevenue, 2)); ?></td>
                    </tr>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm text-slate-600">Payments Received</td>
                        <td class="px-3 py-2 text-sm font-medium text-slate-900 text-right">$<?php echo e(number_format($totalPayments, 2)); ?></td>
                    </tr>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm font-medium text-slate-900">Outstanding Receivables</td>
                        <td class="px-3 py-2 text-sm font-bold text-amber-600 text-right">$<?php echo e(number_format($outstandingReceivables, 2)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                <h3 class="text-sm font-semibold text-slate-900">Expense Breakdown</h3>
            </div>
            <table class="w-full">
                <tbody>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm text-slate-600">Total Expenses</td>
                        <td class="px-3 py-2 text-sm font-medium text-slate-900 text-right">$<?php echo e(number_format($totalExpenses, 2)); ?></td>
                    </tr>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm text-slate-600">Total Bills</td>
                        <td class="px-3 py-2 text-sm font-medium text-slate-900 text-right">$<?php echo e(number_format($totalBills, 2)); ?></td>
                    </tr>
                    <tr class="table-row">
                        <td class="px-3 py-2 text-sm font-medium text-slate-900">Outstanding Payables</td>
                        <td class="px-3 py-2 text-sm font-bold text-red-600 text-right">$<?php echo e(number_format($outstandingPayables, 2)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="card shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
            <h3 class="text-sm font-semibold text-slate-900">Profit & Loss Summary</h3>
        </div>
        <table class="w-full">
            <tbody>
                <tr class="table-row">
                    <td class="px-4 py-3 text-sm font-medium text-slate-900">Total Revenue</td>
                    <td class="px-4 py-3 text-sm font-bold text-emerald-600 text-right">$<?php echo e(number_format($totalRevenue, 2)); ?></td>
                </tr>
                <tr class="table-row">
                    <td class="px-4 py-3 text-sm font-medium text-slate-900">Total Expenses</td>
                    <td class="px-4 py-3 text-sm font-bold text-red-600 text-right">- $<?php echo e(number_format($totalExpenses, 2)); ?></td>
                </tr>
                <tr class="border-t-2 border-slate-300">
                    <td class="px-4 py-3 text-sm font-bold text-slate-900">Net Profit / (Loss)</td>
                    <td class="px-4 py-3 text-sm font-bold <?php echo e($netProfit >= 0 ? 'text-blue-600' : 'text-red-600'); ?> text-right">
                        <?php echo e($netProfit >= 0 ? '+' : ''); ?>$<?php echo e(number_format($netProfit, 2)); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\finance\financial-reports.blade.php ENDPATH**/ ?>