<?php $__env->startSection('title', isset($paymentGateway) ? 'Edit Gateway' : 'Add Gateway'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('payment-gateways.index')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Back to Gateways</a>
    </div>

    <div class="card shadow-sm p-6 border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6"><?php echo e(isset($paymentGateway) ? 'Edit Payment Gateway' : 'Add Payment Gateway'); ?></h1>

        <form method="POST" action="<?php echo e(isset($paymentGateway) ? route('payment-gateways.update', $paymentGateway) : route('payment-gateways.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($paymentGateway)): ?>
            <?php echo method_field('PUT'); ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Gateway Name *</label>
                    <input type="text" name="name" class="input-field w-full <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('name', $paymentGateway->name ?? '')); ?>" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Provider *</label>
                    <select name="provider" class="select-field w-full <?php $__errorArgs = ['provider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">Select provider</option>
                        <option value="upi" <?php echo e(old('provider', $paymentGateway->provider ?? '') == 'upi' ? 'selected' : ''); ?>>UPI</option>
                        <option value="stripe" <?php echo e(old('provider', $paymentGateway->provider ?? '') == 'stripe' ? 'selected' : ''); ?>>Stripe</option>
                        <option value="paypal" <?php echo e(old('provider', $paymentGateway->provider ?? '') == 'paypal' ? 'selected' : ''); ?>>PayPal</option>
                        <option value="razorpay" <?php echo e(old('provider', $paymentGateway->provider ?? '') == 'razorpay' ? 'selected' : ''); ?>>Razorpay</option>
                        <option value="other" <?php echo e(old('provider', $paymentGateway->provider ?? '') == 'other' ? 'selected' : ''); ?>>Other</option>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['provider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="border-t border-slate-200 pt-4">
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">UPI Configuration</h3>
                    <p class="text-xs text-slate-500 mb-3">These fields are used when provider is set to UPI.</p>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">VPA (UPI ID) *</label>
                            <input type="text" name="configuration[vpa]" class="input-field w-full"
                                   value="<?php echo e(old('configuration.vpa', $paymentGateway->configuration['vpa'] ?? '')); ?>"
                                   placeholder="merchant@upi">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Merchant Name *</label>
                            <input type="text" name="configuration[merchant_name]" class="input-field w-full"
                                   value="<?php echo e(old('configuration.merchant_name', $paymentGateway->configuration['merchant_name'] ?? '')); ?>"
                                   placeholder="Your Business Name">
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                           <?php echo e(old('is_active', $paymentGateway->is_active ?? false) ? 'checked' : ''); ?>>
                    <label for="is_active" class="text-sm text-slate-700">Active</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                <a href="<?php echo e(route('settings.payment-gateways.index')); ?>" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="btn-primary"><?php echo e(isset($paymentGateway) ? 'Update' : 'Create'); ?> Gateway</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\settings\payment-gateways\form.blade.php ENDPATH**/ ?>