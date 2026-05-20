<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search warehouses..." class="input-field w-full sm:w-72">
            <select wire:model.live="statusFilter" class="select-field">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Warehouse
        </button>
    </div>
    <div class="card shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-2">Code</th><th class="text-left px-3 py-2">Name</th><th class="text-left px-3 py-2">City</th><th class="text-left px-3 py-2">Country</th><th class="text-left px-3 py-2">Phone</th><th class="text-left px-3 py-2">Status</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="table-row">
                    <td class="px-3 py-2 text-sm font-mono text-slate-500"><?php echo e($warehouse->code); ?></td>
                    <td class="px-3 py-2 text-sm font-medium text-slate-900"><?php echo e($warehouse->name); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($warehouse->city ?? '-'); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($warehouse->country ?? '-'); ?></td>
                    <td class="px-3 py-2 text-sm text-slate-500"><?php echo e($warehouse->phone ?? '-'); ?></td>
                    <td class="px-3 py-2">
                        <span class="badge badge-<?php echo e($warehouse->status === 'active' ? 'success' : 'danger'); ?>"><?php echo e(ucfirst($warehouse->status)); ?></span>
                    </td>
                    <td class="px-3 py-2 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('<?php echo e($warehouse->id); ?>')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button><button wire:click="confirmDelete('<?php echo e($warehouse->id); ?>')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="px-3 py-8 text-center text-slate-500">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <p class="text-sm">No warehouses found. Click "Add Warehouse" to create one.</p>
                    </div>
                </td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-3 py-2 border-t border-slate-200"><?php echo e($warehouses->links()); ?></div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForm): ?>
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900"><?php echo e($editId ? 'Edit Warehouse' : 'Add New Warehouse'); ?></h3>
                    <button type="button" wire:click="resetForm" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Warehouse Name *</label><input type="text" wire:model="name" class="input-field w-full <?php $__errorArgs = ['name'];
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
                            <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Code *</label><input type="text" wire:model="code" class="input-field w-full <?php $__errorArgs = ['code'];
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
                        <div class="border-t border-slate-200 pt-4">
                            <h4 class="text-sm font-semibold text-slate-900 mb-3">Address</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="col-span-2"><label class="block text-sm font-medium text-slate-700 mb-1.5">Address Line 1</label><input type="text" wire:model="address1" class="input-field w-full"></div>
                                <div class="col-span-2"><label class="block text-sm font-medium text-slate-700 mb-1.5">Address Line 2</label><input type="text" wire:model="address2" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">City</label><input type="text" wire:model="city" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">State</label><input type="text" wire:model="state" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Postal Code</label><input type="text" wire:model="postalCode" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Country</label><input type="text" wire:model="country" class="input-field w-full"></div>
                            </div>
                        </div>
                        <div class="border-t border-slate-200 pt-4">
                            <h4 class="text-sm font-semibold text-slate-900 mb-3">Contact</h4>
                            <div class="grid grid-cols-3 gap-4">
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Phone</label><input type="text" wire:model="phone" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label><input type="email" wire:model="email" class="input-field w-full"></div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Status *</label><select wire:model="status" class="select-field w-full"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" wire:click="resetForm" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="btn-primary"><?php echo e($editId ? 'Update' : 'Create'); ?> Warehouse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDeleteConfirm): ?>
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2 rounded-full bg-red-100">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Delete Warehouse</h3>
                        <p class="text-sm text-slate-500">This action cannot be undone</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                    <button wire:click="$set('showDeleteConfirm', false)" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                    <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition-colors">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\inventory\warehouses-table.blade.php ENDPATH**/ ?>