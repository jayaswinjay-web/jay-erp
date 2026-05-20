<?php $__env->startSection('title', 'Anna AI Agent Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Anna AI Agent Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor tasks, run audits, research competitors, and auto-improve JAY ERP</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/anna-ai/settings" class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Provider Settings</a>
            <span class="text-xs text-gray-400 px-3 py-1.5 bg-gray-100 rounded-full flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                Agent Active
            </span>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('anna-ai.agent-dashboard');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3651315011-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\anna-ai\dashboard.blade.php ENDPATH**/ ?>