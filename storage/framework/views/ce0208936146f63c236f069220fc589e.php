<div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Companies</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo e($metrics['total_companies'] ?? 0); ?></p>
                    <p class="text-xs text-green-600 mt-1">+<?php echo e($metrics['new_this_month'] ?? 0); ?> this month</p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Companies</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo e($metrics['active_companies'] ?? 0); ?></p>
                    <p class="text-xs text-gray-400 mt-1">of <?php echo e($metrics['total_companies'] ?? 0); ?> total</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo e($metrics['total_users'] ?? 0); ?></p>
                </div>
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">System Revenue</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">$<?php echo e(number_format($metrics['total_revenue'] ?? 0, 2)); ?></p>
                    <p class="text-xs <?php echo e(($metrics['monthly_growth'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'); ?> mt-1">
                        <?php echo e(($metrics['monthly_growth'] ?? 0) >= 0 ? '+' : ''); ?><?php echo e($metrics['monthly_growth'] ?? 0); ?>% vs last month
                    </p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Company Status Distribution</h3>
            <div class="h-64">
                <canvas id="companyStatusChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">New Companies Trend</h3>
            <div class="h-64">
                <canvas id="newCompaniesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Companies</h3>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentCompanies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900"><?php echo e($company->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($company->created_at->diffForHumans()); ?></p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            <?php echo e($company->status === 'active' ? 'bg-green-100 text-green-800' : ''); ?>

                            <?php echo e($company->status === 'trial' ? 'bg-yellow-100 text-yellow-800' : ''); ?>

                            <?php echo e($company->status === 'suspended' ? 'bg-red-100 text-red-800' : ''); ?>">
                            <?php echo e(ucfirst($company->status)); ?>

                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-500 text-center py-4">No companies registered yet.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Trial Companies</span>
                    <span class="text-sm font-semibold text-gray-900"><?php echo e($metrics['trial_companies'] ?? 0); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Suspended Companies</span>
                    <span class="text-sm font-semibold text-gray-900"><?php echo e($metrics['suspended_companies'] ?? 0); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">New This Month</span>
                    <span class="text-sm font-semibold text-gray-900"><?php echo e($metrics['new_this_month'] ?? 0); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Monthly Growth</span>
                    <span class="text-sm font-semibold <?php echo e(($metrics['monthly_growth'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
                        <?php echo e(($metrics['monthly_growth'] ?? 0) >= 0 ? '+' : ''); ?><?php echo e($metrics['monthly_growth'] ?? 0); ?>%
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\dashboard\partials\super-admin.blade.php ENDPATH**/ ?>