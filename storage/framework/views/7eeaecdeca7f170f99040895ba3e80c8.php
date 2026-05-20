<?php $__env->startSection('title', 'Super Admin - JAY ERP'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Super Admin Dashboard</h2>
        <p class="text-sm text-slate-500">Manage JAY ERP</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Companies</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_companies']); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Active Companies</p>
            <p class="text-2xl font-bold text-green-600"><?php echo e($stats['active_companies']); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Users</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_users']); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Promo Codes</p>
            <p class="text-2xl font-bold text-slate-900"><?php echo e($stats['total_promo_codes']); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-900">Recent Companies</h3>
                <a href="<?php echo e(route('super-admin.companies')); ?>" class="text-xs text-[#0F4C81]">View All</a>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentCompanies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                <div>
                    <p class="text-sm text-slate-900"><?php echo e($company->name); ?></p>
                    <p class="text-xs text-slate-500"><?php echo e($company->email); ?></p>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo e($company->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800'); ?>">
                    <?php echo e($company->status); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-slate-500">No companies yet</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-900">Recent Promo Codes</h3>
                <a href="<?php echo e(route('super-admin.promo-codes')); ?>" class="text-xs text-[#0F4C81]">View All</a>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentPromoCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                <div>
                    <p class="text-sm font-mono text-slate-900"><?php echo e($promo->code); ?></p>
                    <p class="text-xs text-slate-500"><?php echo e($promo->company_name ?? 'No company'); ?></p>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo e($promo->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800'); ?>">
                    <?php echo e($promo->type); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-slate-500">No promo codes yet</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\super-admin\dashboard.blade.php ENDPATH**/ ?>