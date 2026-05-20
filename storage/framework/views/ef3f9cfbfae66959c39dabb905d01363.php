<div x-data="kanbanBoard()">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-slate-900">Leads Pipeline</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card shadow-sm p-4">
                <h3 class="text-sm font-semibold text-slate-900 mb-3 capitalize"><?php echo e($stage); ?></h3>
                <div class="space-y-2 min-h-[200px]"
                     x-on:drop="handleDrop($event, '<?php echo e($stage); ?>')"
                     x-on:dragover.prevent
                     x-on:dragenter.prevent>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $leads[$stage]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm cursor-move hover:shadow-md transition-shadow"
                             draggable="true"
                             x-on:dragstart="handleDragStart($event, <?php echo e($lead['id']); ?>, '<?php echo e($stage); ?>')">
                            <p class="text-sm font-medium text-slate-900"><?php echo e($lead['name']); ?></p>
                            <p class="text-xs text-slate-500 mt-1"><?php echo e($lead['company']); ?></p>
                            <p class="text-xs font-semibold text-slate-700 mt-1">$<?php echo e(number_format($lead['value'])); ?></p>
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
                window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('moveLead', this.draggedId, this.draggedFrom, to);
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\jay erp\resources\views\livewire\sales\leads-kanban.blade.php ENDPATH**/ ?>