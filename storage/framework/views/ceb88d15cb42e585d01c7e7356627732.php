<div>
    <?php if (isset($component)) { $__componentOriginal724b28e5e65212819acb872001ada085 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal724b28e5e65212819acb872001ada085 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-page-header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Trial Balance <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal724b28e5e65212819acb872001ada085)): ?>
<?php $attributes = $__attributesOriginal724b28e5e65212819acb872001ada085; ?>
<?php unset($__attributesOriginal724b28e5e65212819acb872001ada085); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal724b28e5e65212819acb872001ada085)): ?>
<?php $component = $__componentOriginal724b28e5e65212819acb872001ada085; ?>
<?php unset($__componentOriginal724b28e5e65212819acb872001ada085); ?>
<?php endif; ?>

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
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Debit</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Credit</th>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('body', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($account['code']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($account['name']); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">$<?php echo e(number_format($account['debit'], 2)); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-900 text-right">$<?php echo e(number_format($account['credit'], 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <tr class="font-bold bg-gray-50">
                <td colspan="2" class="px-3 py-1 text-sm text-gray-900">Totals</td>
                <td class="px-3 py-1 text-sm text-gray-900 text-right">$<?php echo e(number_format($this->totalDebit, 2)); ?></td>
                <td class="px-3 py-1 text-sm text-gray-900 text-right">$<?php echo e(number_format($this->totalCredit, 2)); ?></td>
            </tr>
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
</div><?php /**PATH D:\jay erp\resources\views\livewire\finance\trial-balance.blade.php ENDPATH**/ ?>