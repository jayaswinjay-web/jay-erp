<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search entries..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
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
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('body', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($entry['date']); ?></td>
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($entry['reference']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($entry['description']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">$<?php echo e(number_format($entry['amount'], 2)); ?></td>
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

    <div class="mt-4"><?php echo e($entries->links()); ?></div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\finance\journal-entries-table.blade.php ENDPATH**/ ?>