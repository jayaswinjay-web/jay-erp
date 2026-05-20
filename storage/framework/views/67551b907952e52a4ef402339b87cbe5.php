<?php $__env->startSection('title', 'Payments'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Payments</h1>
        <a href="<?php echo e(route('finance.payments.index')); ?>" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Refresh
        </a>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left px-3 py-2">Payment #</th>
                    <th class="text-left px-3 py-2">Invoice</th>
                    <th class="text-left px-3 py-2">Amount</th>
                    <th class="text-left px-3 py-2">Method</th>
                    <th class="text-left px-3 py-2">Reference</th>
                    <th class="text-left px-3 py-2">Status</th>
                    <th class="text-left px-3 py-2">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-indigo-600"><?php echo e($payment->payment_number); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($payment->invoice?->invoice_number ?? '-'); ?></td>
                    <td class="px-3 py-2 text-sm font-medium text-slate-900">₹<?php echo e(number_format($payment->amount, 2)); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-600"><?php echo e(ucfirst($payment->payment_method ?? 'upi')); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-500 font-mono"><?php echo e($payment->reference_number ?? '-'); ?></td>
                    <td class="px-3 py-2">
                        <?php
                            $statusColors = ['pending' => 'warning', 'completed' => 'success', 'failed' => 'danger', 'cancelled' => 'neutral'];
                            $color = $statusColors[$payment->status] ?? 'neutral';
                        ?>
                        <span class="badge badge-<?php echo e($color); ?>"><?php echo e(ucfirst($payment->status ?? 'pending')); ?></span>
                    </td>
                    <td class="px-3 py-2 text-sm text-slate-500"><?php echo e($payment->payment_date?->format('M d, Y') ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-3 py-8 text-center text-slate-500">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <p class="text-sm">No payments found.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200"><?php echo e($payments->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\finance\payments\index.blade.php ENDPATH**/ ?>