<div>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-slate-900">Tasks</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" x-data="kanbanBoard()">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card shadow-sm p-4">
                <h3 class="text-sm font-semibold text-slate-900 mb-3 capitalize"><?php echo e(str_replace('-', ' ', $stage)); ?></h3>
                <div class="space-y-2 min-h-[200px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tasks[$stage]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                            <p class="text-sm font-medium text-slate-900"><?php echo e($task['title']); ?></p>
                            <p class="text-xs text-slate-500 mt-1"><?php echo e($task['project']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function kanbanBoard() {
    return {
        draggedId: null,
        draggedFrom: null,
        handleDragStart(event, id, from) {
            this.draggedId = id;
            this.draggedFrom = from;
        },
        handleDrop(event, to) {
            if (this.draggedFrom !== to) {
                window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('moveTask', this.draggedId, this.draggedFrom, to);
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\jay erp\resources\views/livewire/projects/tasks-kanban.blade.php ENDPATH**/ ?>