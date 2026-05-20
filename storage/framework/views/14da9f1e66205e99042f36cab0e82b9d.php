<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Promo Codes</h2>
            <p class="text-sm text-slate-500">Create promo codes for enterprises</p>
        </div>
        <button onclick="document.getElementById('createModal').showModal()" class="bg-[#0F4C81] text-white px-4 py-2 rounded-lg text-sm">+ Create Promo Code</button>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Code</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Type</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Company</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Uses</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $promoCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-sm font-mono font-medium text-slate-900"><?php echo e($promo->code); ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e(ucfirst($promo->type)); ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e($promo->company_name ?? '-'); ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e($promo->uses_count); ?>/<?php echo e($promo->max_uses); ?></td>
                    <td class="px-4 py-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($promo->status === 'active'): ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        <?php else: ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800"><?php echo e($promo->status); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?php echo e($promo->created_at?->format('M d, Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No promo codes yet</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-200"><?php echo e($promoCodes->links()); ?></div>
    </div>
</div>

<dialog id="createModal" class="modal">
    <div class="modal-box">
        <h3 class="text-lg font-semibold mb-4">Create Promo Code</h3>
        <form method="POST" action="<?php echo e(route('super-admin.promo-codes.create')); ?>">
            <?php echo csrf_field(); ?>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Promo Code *</label>
                    <input type="text" name="code" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm uppercase" placeholder="AUTO-GENERATED">
                    <p class="text-xs text-slate-500 mt-1">Leave empty to auto-generate</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Type *</label>
                        <select name="type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            <option value="trial">Trial</option>
                            <option value="professional">Professional</option>
                            <option value="enterprise">Enterprise</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Max Uses *</label>
                        <input type="number" name="max_uses" value="1" min="1" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Company Name</label>
                    <input type="text" name="company_name" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Expires At</label>
                    <input type="date" name="expires_at" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('createModal').close()" class="px-4 py-2 border border-slate-300 rounded-lg text-sm">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-[#0F4C81] text-white rounded-lg text-sm">Create</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog><?php /**PATH D:\jay erp\resources\views\super-admin\promo-codes.blade.php ENDPATH**/ ?>