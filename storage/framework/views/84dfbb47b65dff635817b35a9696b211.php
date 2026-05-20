<div>
    <div class="mb-6">
        <?php if (isset($component)) { $__componentOriginalde6ec2c366000a45d20b4a5db26717c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-input','data' => ['label' => 'Invoice #','name' => 'invoiceNumber','wire:model' => 'invoiceNumber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Invoice #','name' => 'invoiceNumber','wire:model' => 'invoiceNumber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $attributes = $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $component = $__componentOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
    </div>

    <!-- Line Items -->
    <div class="mb-6">
        <h3 class="text-sm font-medium text-gray-900 mb-3">Line Items</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lineItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex gap-4 mb-3">
                <input type="text" wire:model="lineItems.<?php echo e($index); ?>.product" placeholder="Product" class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <input type="number" wire:model="lineItems.<?php echo e($index); ?>.quantity" placeholder="Qty" class="w-20 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <input type="number" wire:model="lineItems.<?php echo e($index); ?>.price" placeholder="Price" class="w-32 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <button wire:click="removeLineItem(<?php echo e($index); ?>)" class="text-red-600">Remove</button>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <button wire:click="addLineItem" class="text-sm text-blue-600">+ Add Item</button>
    </div>

    <!-- Totals -->
    <div class="border-t pt-4">
        <div class="flex justify-between text-sm mb-2">
            <span>Subtotal:</span>
            <span>$<?php echo e(number_format($this->subtotal, 2)); ?></span>
        </div>
        <div class="flex justify-between text-sm mb-2">
            <span>Tax (<?php echo e($taxRate); ?>%):</span>
            <span>$<?php echo e(number_format($this->subtotal * ($taxRate / 100), 2)); ?></span>
        </div>
        <div class="flex justify-between text-sm font-bold">
            <span>Total:</span>
            <span>$<?php echo e(number_format($this->total, 2)); ?></span>
        </div>
    </div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\sales\invoice-form.blade.php ENDPATH**/ ?>