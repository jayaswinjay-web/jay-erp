<?php $__env->startSection('title', 'Create Custom Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Create Custom Dashboard</h1>
    
    <form method="POST" action="<?php echo e(route('dashboards.store')); ?>" class="bg-white rounded-lg shadow p-6">
        <?php echo csrf_field(); ?>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Dashboard Name</label>
            <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_default" value="1" class="rounded border-gray-300 text-blue-600">
                <span class="ml-2 text-sm text-gray-700">Set as default dashboard</span>
            </label>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Create Dashboard
            </button>
            <a href="<?php echo e(route('dashboard.index')); ?>" class="px-6 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
    
    <!-- Available Widgets -->
    <div class="mt-8">
        <h2 class="text-xl font-semibold mb-4">Available Widgets</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['revenue', 'expenses', 'net_profit', 'outstanding', 'cash_in_hand', 'active_projects', 'pending_tasks', 'top_customers', 'lead_pipeline', 'recent_invoices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $widget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white p-4 rounded-lg border border-gray-200 hover:border-blue-300 cursor-pointer">
                    <div class="flex items-center justify-between">
                        <span class="font-medium"><?php echo e(ucfirst(str_replace('_', ' ', $widget))); ?></span>
                        <button type="button" class="text-blue-600 hover:text-blue-800 text-sm">
                            + Add
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\dashboards\create.blade.php ENDPATH**/ ?>