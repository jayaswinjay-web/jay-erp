<?php $__env->startSection('title', 'Payment Gateways'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Payment Gateways</h1>
        <a href="<?php echo e(route('payment-gateways.create')); ?>" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Gateway
        </a>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left px-3 py-2">Name</th>
                    <th class="text-left px-3 py-2">Provider</th>
                    <th class="text-left px-3 py-2">VPA</th>
                    <th class="text-left px-3 py-2">Status</th>
                    <th class="text-center px-3 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $gateways; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gateway): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-medium text-slate-900"><?php echo e($gateway->name); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-600"><?php echo e(ucfirst($gateway->provider)); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-500 font-mono"><?php echo e($gateway->configuration['vpa'] ?? '-'); ?></td>
                    <td class="px-3 py-2">
                        <span class="badge badge-<?php echo e($gateway->is_active ? 'success' : 'neutral'); ?>">
                            <?php echo e($gateway->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex items-center justify-center gap-2">
                             <a href="<?php echo e(route('payment-gateways.edit', $gateway)); ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</a>
                             <form method="POST" action="<?php echo e(route('settings.payment-gateways.toggle-active', $gateway)); ?>" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-<?php echo e($gateway->is_active ? 'amber' : 'green'); ?>-600 hover:text-<?php echo e($gateway->is_active ? 'amber' : 'green'); ?>-800 text-sm font-medium">
                                    <?php echo e($gateway->is_active ? 'Deactivate' : 'Activate'); ?>

                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('payment-gateways.destroy', $gateway)); ?>" class="inline" onsubmit="return confirm('Delete this gateway?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-3 py-8 text-center text-slate-500">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            <p class="text-sm">No payment gateways configured. Click "Add Gateway" to add one.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200"><?php echo e($gateways->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\settings\payment-gateways\index.blade.php ENDPATH**/ ?>