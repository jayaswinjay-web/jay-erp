<?php $__env->startSection('title', 'Job Position Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900"><?php echo e($jobPosition->name); ?></h1>
            <a href="<?php echo e(route('job-positions.index')); ?>" class="btn-secondary inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m0 0h18M14 5h7m0 0v14"></path></svg>
                Back to Positions
            </a>
        </div>
        <div class="card shadow-sm p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><span class="text-sm text-slate-500">Name</span><p class="text-slate-900 font-medium"><?php echo e($jobPosition->name); ?></p></div>
                <div><span class="text-sm text-slate-500">Location</span><p class="text-slate-900"><?php echo e($jobPosition->location ?? '-'); ?></p></div>
                <div><span class="text-sm text-slate-500">Employment Type</span><p class="text-slate-900"><?php echo e(ucfirst($jobPosition->employment_type ?? '-')); ?></p></div>
                <div><span class="text-sm text-slate-500">Status</span><p><span class="badge-<?php echo e($jobPosition->is_published ? 'success' : 'warning'); ?>"><?php echo e($jobPosition->is_published ? 'Published' : 'Draft'); ?></span></p></div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobPosition->description): ?>
            <div><span class="text-sm text-slate-500">Description</span><p class="text-slate-900 mt-1"><?php echo e($jobPosition->description); ?></p></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="mt-4 flex gap-3">
            <a href="<?php echo e(route('job-positions.edit', $jobPosition)); ?>" class="btn-primary">Edit</a>
            <form action="<?php echo e(route('job-positions.destroy', $jobPosition)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn-secondary text-red-600 hover:text-red-700">Delete</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\hr\job-positions\show.blade.php ENDPATH**/ ?>