<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search movements..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
    </div>

    <?php if (isset($component)) { $__componentOriginal5da61473eb1f42ca1d5516b900c2db07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5da61473eb1f42ca1d5516b900c2db07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-table','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
         <?php $__env->slot('head', null, []); ?> 
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('body', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($movement['product']); ?></td>
                    <td class="px-3 py-1">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo e($movement['type'] === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                            <?php echo e(ucfirst($movement['type'])); ?>

                        </span>
                    </td>
                    <td class="px-3 py-1 text-sm text-gray-900"><?php echo e($movement['quantity']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($movement['date']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($movement['reference']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5da61473eb1f42ca1d5516b900c2db07)): ?>
<?php $attributes = $__attributesOriginal5da61473eb1f42ca1d5516b900c2db07; ?>
<?php unset($__attributesOriginal5da61473eb1f42ca1d5516b900c2db07); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5da61473eb1f42ca1d5516b900c2db07)): ?>
<?php $component = $__componentOriginal5da61473eb1f42ca1d5516b900c2db07; ?>
<?php unset($__componentOriginal5da61473eb1f42ca1d5516b900c2db07); ?>
<?php endif; ?>

    <div class="mt-4"><?php echo e($movements->links()); ?></div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\inventory\stock-movements-table.blade.php ENDPATH**/ ?>