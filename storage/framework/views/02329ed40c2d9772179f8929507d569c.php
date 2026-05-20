<div>
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search projects..." class="w-full px-3 py-1 border border-gray-300 rounded-md text-sm">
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
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
            <th class="px-3 py-1.5 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-3 py-1.5 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('body', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-1 text-sm font-medium text-gray-900"><?php echo e($project->name); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-600"><?php echo e($project->client?->name ?? $project->client_name ?? '-'); ?></td>
                    <td class="px-3 py-1 text-sm text-gray-900">$<?php echo e(number_format($project->budget ?? 0, 2)); ?></td>
                    <td class="px-3 py-1"><?php if (isset($component)) { $__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-badge','data' => ['status' => $project->status ?? 'draft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->status ?? 'draft')]); ?>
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
                    <td class="px-3 py-1 text-right text-sm">
                        <a href="<?php echo e(route('projects.show', $project->id) ?? '#'); ?>" class="text-blue-600 hover:text-blue-900">Edit</a>
                    </td>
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

    <div class="mt-4"><?php echo e($projects->links()); ?></div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\projects\projects-table.blade.php ENDPATH**/ ?>