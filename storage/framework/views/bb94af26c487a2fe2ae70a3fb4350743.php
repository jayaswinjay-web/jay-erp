<div class="p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">All Companies</h2>
        <p class="text-sm text-slate-500">Companies using JAY ERP</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Company</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Industry</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Users</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-slate-900"><?php echo e($company->name); ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($company->email); ?></div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e(ucfirst($company->industry ?? '-')); ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e($company->users_count); ?></td>
                    <td class="px-4 py-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company->status === 'active'): ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        <?php elseif($company->status === 'inactive'): ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">Inactive</span>
                        <?php else: ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Suspended</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e($company->created_at?->format('M d, Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No companies yet</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-200"><?php echo e($companies->links()); ?></div>
    </div>
</div><?php /**PATH D:\jay erp\resources\views\super-admin\companies.blade.php ENDPATH**/ ?>