<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search work orders..." class="px-3 py-1 border border-gray-300 rounded-md text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
            <select wire:model.live="statusFilter" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="in_production">In Production</option>
                <option value="quality_check">Quality Check</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <button wire:click="openCreate" class="btn-primary whitespace-nowrap">+ Add Work Order</button>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead><tr class="table-header"><th class="text-left px-3 py-1.5">WO #</th><th class="text-left px-3 py-1.5">Product</th><th class="text-left px-3 py-1.5">Planned</th><th class="text-left px-3 py-1.5">Produced</th><th class="text-left px-3 py-1.5">Start Date</th><th class="text-left px-3 py-1.5">Status</th><th class="text-center px-3 py-1.5">Actions</th></tr></thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $workOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="table-row">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900 font-mono"><?php echo e($wo->work_order_number); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($wo->bom?->product?->name ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e(number_format($wo->quantity_planned, 2)); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e(number_format($wo->quantity_produced, 2)); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($wo->start_date ? $wo->start_date->format('Y-m-d') : '-'); ?></td>
                    <td class="px-3 py-1">
                        <?php $sc = ['draft' => 'gray', 'in_production' => 'info', 'quality_check' => 'warning', 'completed' => 'success', 'cancelled' => 'danger']; ?>
                        <span class="badge badge-<?php echo e($sc[$wo->status] ?? 'gray'); ?>"><?php echo e(str_replace('_', ' ', ucfirst($wo->status))); ?></span>
                    </td>
                    <td class="px-3 py-1 text-center"><div class="flex items-center justify-center gap-2"><button wire:click="openEdit('<?php echo e($wo->id); ?>')" class="text-[#0F4C81] hover:text-[#1E293B] text-sm font-medium">Edit</button><button wire:click="confirmDelete('<?php echo e($wo->id); ?>')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></div></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="px-3 py-6 text-center text-gray-500">No work orders found. Click "Add Work Order" to create one.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <div class="px-3 py-1.5 border-t border-gray-200"><?php echo e($workOrders->links()); ?></div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForm): ?>
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="resetForm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="resetForm"></div>
            <div class="relative bg-white rounded-lg max-w-2xl w-full p-6 max-h-screen overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4"><?php echo e($editId ? 'Edit Work Order' : 'Add New Work Order'); ?></h3>
                <form wire:submit="save">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">WO Number *</label><input type="text" wire:model="workOrderNumber" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] <?php $__errorArgs = ['workOrderNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['workOrderNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">BOM *</label><select wire:model="bomId" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="">-- Select BOM --</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $boms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->id); ?>"><?php echo e($b->name); ?> (v<?php echo e($b->version); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Sales Order</label><select wire:model="salesOrderId" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="">-- None --</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $salesOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $so): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($so->id); ?>"><?php echo e($so->order_number); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Status *</label><select wire:model="status" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"><option value="draft">Draft</option><option value="in_production">In Production</option><option value="quality_check">Quality Check</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label><input type="date" wire:model="startDate" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] <?php $__errorArgs = ['startDate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['startDate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">End Date</label><input type="date" wire:model="endDate" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Planned *</label><input type="number" wire:model="quantityPlanned" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81] <?php $__errorArgs = ['quantityPlanned'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['quantityPlanned'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Produced</label><input type="number" wire:model="quantityProduced" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Qty Rejected</label><input type="number" wire:model="quantityRejected" step="0.01" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Notes</label><textarea wire:model="notes" rows="2" class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#0F4C81]"></textarea></div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6"><button type="button" wire:click="resetForm" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button type="submit" class="btn-primary"><?php echo e($editId ? 'Update' : 'Create'); ?> Work Order</button></div>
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
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Work Order</h3>
                <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this work order? This action cannot be undone.</p>
                <div class="flex justify-end gap-3"><button wire:click="$set('showDeleteConfirm', false)" class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</button><button wire:click="delete" class="px-3 py-1 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Delete</button></div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\manufacturing\work-orders-table.blade.php ENDPATH**/ ?>