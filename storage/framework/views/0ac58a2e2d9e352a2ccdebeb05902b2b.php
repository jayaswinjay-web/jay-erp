<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search attendance..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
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
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Check In</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Check Out</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('body', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $attendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($record->employee?->name ?? $record->employee?->first_name ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($record->attendance_date?->format('M d, Y') ?? $record->date ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($record->check_in_time ?? $record->check_in ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($record->check_out_time ?? $record->check_out ?? '-'); ?></td>
                    <td class="px-3 py-1"><?php if (isset($component)) { $__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-badge','data' => ['status' => $record->status ?? 'present']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record->status ?? 'present')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e)): ?>
<?php $attributes = $__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e; ?>
<?php unset($__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e)): ?>
<?php $component = $__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e; ?>
<?php unset($__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e); ?>
<?php endif; ?></td>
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

    <div class="mt-4"><?php echo e($attendance->links()); ?></div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\hr\attendance-table.blade.php ENDPATH**/ ?>