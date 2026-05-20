<?php $__env->startSection('title', 'Anna AI Settings'); ?>

<?php $__env->startSection('content'); ?>
<?php $tab = request('tab', 'providers'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
        </div>
        <div>
            <h1 class="text-xl font-bold text-gray-900">Anna AI Settings</h1>
            <p class="text-sm text-gray-500">Configure AI providers, skills, and knowledge templates</p>
        </div>
    </div>

    <div class="flex gap-1 mb-6 bg-white rounded-xl p-1 border border-gray-200 w-fit">
        <a href="<?php echo e(route('anna-ai.settings', ['tab' => 'providers'])); ?>"
           class="px-4 py-2 text-sm font-medium rounded-lg transition-all <?php echo e($tab === 'providers' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'); ?>">
            Providers
        </a>
        <a href="<?php echo e(route('anna-ai.settings', ['tab' => 'skills'])); ?>"
           class="px-4 py-2 text-sm font-medium rounded-lg transition-all <?php echo e($tab === 'skills' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'); ?>">
            Skills & Templates
        </a>
        <a href="<?php echo e(route('anna-ai.settings', ['tab' => 'general'])); ?>"
           class="px-4 py-2 text-sm font-medium rounded-lg transition-all <?php echo e($tab === 'general' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'); ?>">
            General
        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'providers'): ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('anna-ai.provider-settings');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2498607256-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php elseif($tab === 'skills'): ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('anna-ai.settings');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2498607256-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php elseif($tab === 'general'): ?>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">General Settings</h2>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default System Prompt</label>
                    <textarea rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500" placeholder="You are Anna, an AI assistant for JAY ERP...">You are Anna, an AI assistant for JAY ERP. You help users with data queries, chart generation, predictions, navigation, and record creation. You have access to the company's database and can answer questions about invoices, customers, inventory, employees, sales, purchases, and financial data.</textarea>
                    <p class="text-xs text-gray-400 mt-1">This prompt sets the base behavior for the AI agent.</p>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Anna AI Capabilities</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-3 bg-indigo-50 rounded-lg">
                            <div class="text-sm font-medium text-indigo-900">Data Queries</div>
                            <div class="text-xs text-indigo-600 mt-1">Ask about invoices, customers, inventory, employees, and more</div>
                        </div>
                        <div class="p-3 bg-purple-50 rounded-lg">
                            <div class="text-sm font-medium text-purple-900">Chart Generation</div>
                            <div class="text-xs text-purple-600 mt-1">Say "show me a chart of..." to create visualizations</div>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <div class="text-sm font-medium text-green-900">Predictions</div>
                            <div class="text-xs text-green-600 mt-1">Revenue forecasts, cash flow predictions, trend analysis</div>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <div class="text-sm font-medium text-blue-900">Navigation</div>
                            <div class="text-xs text-blue-600 mt-1">Say "go to..." or "open..." to navigate within JAY ERP</div>
                        </div>
                        <div class="p-3 bg-yellow-50 rounded-lg">
                            <div class="text-sm font-medium text-yellow-900">Record Creation</div>
                            <div class="text-xs text-yellow-600 mt-1">Say "create invoice" or "new customer" to open forms</div>
                        </div>
                        <div class="p-3 bg-red-50 rounded-lg">
                            <div class="text-sm font-medium text-red-900">Reports</div>
                            <div class="text-xs text-red-600 mt-1">Request summaries and reports for any module</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\anna-ai\settings.blade.php ENDPATH**/ ?>