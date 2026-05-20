<?php $__env->startSection('title', 'Timesheets'); ?>
<?php $__env->startSection('content'); ?>
<div class="card shadow-sm overflow-hidden">
    <table class="w-full">
        <thead><tr class="table-header"><th class="text-left px-3 py-2">Employee</th><th class="text-left px-3 py-2">Task</th><th class="text-left px-3 py-2">Date</th><th class="text-left px-3 py-2">Hours</th><th class="text-left px-3 py-2">Status</th><th class="text-center px-3 py-2">Actions</th></tr></thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $timesheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="table-row">
                <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($ts->employee?->name ?? '-'); ?></td>
                <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($ts->task?->name ?? '-'); ?></td>
                <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($ts->date ? \Carbon\Carbon::parse($ts->date)->format('M d, Y') : '-'); ?></td>
                <td class="px-3 py-2 text-sm text-slate-600"><?php echo e($ts->hours); ?></td>
                <td class="px-3 py-2"><span class="badge badge-<?php echo e($ts->status === 'approved' ? 'success' : ($ts->status === 'rejected' ? 'danger' : 'warning')); ?>"><?php echo e(ucfirst($ts->status)); ?></span></td>
                <td class="px-3 py-2 text-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ts->status === 'pending'): ?>
                    <div class="flex items-center justify-center gap-2">
                        <form method="POST" action="/projects/timesheets/<?php echo e($ts->id); ?>/approve"><?php echo e(csrf_field()); ?><button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium">Approve</button></form>
                        <form method="POST" action="/projects/timesheets/<?php echo e($ts->id); ?>/reject"><?php echo e(csrf_field()); ?><button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Reject</button></form>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">
                <div class="flex flex-col items-center gap-2">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-sm">No timesheets found.</p>
                </div>
            </td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
    <div class="px-3 py-2 border-t border-slate-200"><?php echo e($timesheets->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\projects\timesheets\index.blade.php ENDPATH**/ ?>