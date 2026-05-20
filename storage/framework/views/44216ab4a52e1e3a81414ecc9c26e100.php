<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search work centers..." class="px-3 py-1 border border-gray-300 rounded-md text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
            <select wire:model.live="statusFilter" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">+ Add Work Center</button>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-1.5">Name</th><th class="text-left px-3 py-1.5">Code</th><th class="text-left px-3 py-1.5">Capacity/hr</th><th class="text-left px-3 py-1.5">Cost/hr</th><th class="text-left px-3 py-1.5">Status</th><th class="text-center px-3 py-1.5">Actions</th></tr></thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $workCenters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="table-row">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($wc->name); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600 font-mono"><?php echo e($wc->code); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($wc->capacity_per_hour ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($wc->cost_per_hour ? '$'.number_format($wc->cost_per_hour, 2) : '-'); ?></td>
                    <td class="px-3 py-1">
                        <span class="badge badge-<?php echo e($wc->status === 'active' ? 'success' : 'danger'); ?>"><?php echo e(ucfirst($wc->status)); ?></span>
                    </td>
                    <td class="px-3 py-1 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('<?php echo e($wc->id); ?>')" class="text-[#0F4C81] hover:text-[#1E293B] text-sm font-medium">Edit</button><button wire:click="confirmDelete('<?php echo e($wc->id); ?>')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">No work centers found. Click "Add Work Center" to create one.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-3 py-1.5 border-t border-gray-200"><?php echo e($workCenters->links()); ?></div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForm): ?>
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-lg max-w-xl w-full p-6 max-h-screen overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4"><?php echo e($editId ? 'Edit Work Center' : 'Add New Work Center'); ?></h3>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" wire:model="name" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Code *</label><input type="text" wire:model="code" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><input type="text" wire:model="description" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Capacity per Hour</label><input type="number" wire:model="capacityPerHour" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Cost per Hour</label><input type="number" wire:model="costPerHour" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Status *</label><select wire:model="status" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6"><button type="button" wire:click="resetForm" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button type="submit" class="btn-primary"><?php echo e($editId ? 'Update' : 'Create'); ?> Work Center</button></div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDeleteConfirm): ?>
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="relative bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Work Center</h3>
                <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this work center? This action cannot be undone.</p>
                <div class="flex justify-end gap-3"><button wire:click="$set('showDeleteConfirm', false)" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button wire:click="delete" class="px-3 py-1 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Delete</button></div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\manufacturing\work-centers-table.blade.php ENDPATH**/ ?>