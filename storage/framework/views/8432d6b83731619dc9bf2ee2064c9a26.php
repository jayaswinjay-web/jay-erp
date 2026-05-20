<div class="card shadow-sm p-5">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($title)): ?>
        <h3 class="text-sm font-semibold text-slate-900 mb-4"><?php echo e($title); ?></h3>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <canvas id="<?php echo e($id ?? 'chart-' . uniqid()); ?>" <?php echo e($attributes); ?>></canvas>
</div>
<?php /**PATH D:\jay erp\resources\views\components\app-chart.blade.php ENDPATH**/ ?>