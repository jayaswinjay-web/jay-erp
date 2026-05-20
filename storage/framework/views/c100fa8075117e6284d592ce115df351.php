<div>
    <form wire:submit="save" class="space-y-4">
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
            <input type="file" wire:model="file" class="hidden" id="fileUpload">
            <label for="fileUpload" class="cursor-pointer">
                <div class="text-gray-600">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-2">Click to upload or drag and drop</p>
                    <p class="text-xs text-gray-500">Max file size: 10MB</p>
                </div>
            </label>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($file): ?>
            <div class="text-sm text-gray-600">
                Selected: <?php echo e($file->getClientOriginalName()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if (isset($component)) { $__componentOriginalf3ed527ffcc72831c65780b3a161247c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf3ed527ffcc72831c65780b3a161247c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-button','data' => ['type' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit']); ?>Upload <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf3ed527ffcc72831c65780b3a161247c)): ?>
<?php $attributes = $__attributesOriginalf3ed527ffcc72831c65780b3a161247c; ?>
<?php unset($__attributesOriginalf3ed527ffcc72831c65780b3a161247c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf3ed527ffcc72831c65780b3a161247c)): ?>
<?php $component = $__componentOriginalf3ed527ffcc72831c65780b3a161247c; ?>
<?php unset($__componentOriginalf3ed527ffcc72831c65780b3a161247c); ?>
<?php endif; ?>
    </form>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($uploadedFiles) > 0): ?>
        <div class="mt-6">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Uploaded Files</h4>
            <div class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $uploadedFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-md">
                        <span class="text-sm text-gray-900"><?php echo e($file['name']); ?></span>
                        <span class="text-xs text-gray-500"><?php echo e(round($file['size'] / 1024, 2)); ?> KB</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH D:\jay erp\resources\views\livewire\shared\file-upload.blade.php ENDPATH**/ ?>