<?php $__env->startSection('title', $company->name . ' - Company Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="<?php echo e(route('super-admin.companies')); ?>" class="text-sm text-[#0F4C81] mb-2">&larr; Back to Companies</a>
            <h2 class="text-xl font-bold text-slate-900"><?php echo e($company->name); ?></h2>
            <p class="text-sm text-slate-500"><?php echo e($company->email); ?></p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="<?php echo e(route('super-admin.company.status', $company->id)); ?>">
                <?php echo csrf_field(); ?>
                <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="active" <?php echo e($company->status === 'active' ? 'selected' : ''); ?>>Active</option>
                    <option value="inactive" <?php echo e($company->status === 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                    <option value="suspended" <?php echo e($company->status === 'suspended' ? 'selected' : ''); ?>>Suspended</option>
                </select>
            </form>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Industry</p>
            <p class="text-lg font-semibold text-slate-900"><?php echo e(ucfirst($company->industry ?? '-')); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Size</p>
            <p class="text-lg font-semibold text-slate-900"><?php echo e($company->company_size ?? '-'); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Users</p>
            <p class="text-lg font-semibold text-slate-900"><?php echo e($company->users_count); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Status</p>
            <span class="px-2 py-1 rounded-full text-sm font-medium <?php echo e($company->status === 'active' ? 'bg-green-100 text-green-800' : ($company->status === 'suspended' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-800')); ?>">
                <?php echo e(ucfirst($company->status)); ?>

            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Invoices</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_invoices']); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Payments</p>
            <p class="text-2xl font-bold text-slate-900">$<?php echo e(number_format($stats['total_payments'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Leads</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_leads']); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Customers</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_customers']); ?></p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5">
        <h3 class="text-sm font-semibold text-slate-900 mb-4">Company Users</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center justify-between py-2 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-sm font-medium text-slate-600">
                    <?php echo e(substr($user->name, 0, 2)); ?>

                </div>
                <div>
                    <p class="text-sm text-slate-900"><?php echo e($user->name); ?></p>
                    <p class="text-xs text-slate-500"><?php echo e($user->email); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-500">No users</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\super-admin\company-detail.blade.php ENDPATH**/ ?>