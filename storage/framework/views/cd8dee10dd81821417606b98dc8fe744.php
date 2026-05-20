<div class="space-y-4">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['improvement_score'])): ?>
    <div class="flex items-center gap-4">
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="text-xs text-gray-500">Score Before</div>
            <div class="text-lg font-bold <?php echo e(($improvement['improvement_score']['score_before'] ?? 0) >= 80 ? 'text-green-600' : 'text-yellow-600'); ?>"><?php echo e($improvement['improvement_score']['score_before'] ?? 0); ?></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="text-xs text-gray-500">Score After</div>
            <div class="text-lg font-bold <?php echo e(($improvement['improvement_score']['score_after'] ?? 0) >= 80 ? 'text-green-600' : 'text-yellow-600'); ?>"><?php echo e($improvement['improvement_score']['score_after'] ?? 0); ?></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="text-xs text-gray-500">Change</div>
            <div class="text-lg font-bold <?php echo e(($improvement['improvement_score']['change'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
                <?php echo e(($improvement['improvement_score']['change'] ?? 0) > 0 ? '+' : ''); ?><?php echo e($improvement['improvement_score']['change'] ?? 0); ?>

            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="text-xs text-gray-500">Issues Fixed</div>
            <div class="text-lg font-bold text-green-600"><?php echo e($improvement['improvement_score']['issues_fixed'] ?? 0); ?></div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['plan'])): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Improvement Plan (<?php echo e(count($improvement['plan'])); ?> items)</h3>
        <div class="space-y-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $improvement['plan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-start gap-3 p-3 rounded-lg <?php echo e($item['priority'] === 'high' ? 'bg-red-50 border border-red-100' : ($item['priority'] === 'medium' ? 'bg-yellow-50 border border-yellow-100' : 'bg-blue-50 border border-blue-100')); ?>">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-medium px-1.5 py-0.5 rounded <?php echo e($item['priority'] === 'high' ? 'bg-red-200 text-red-800' : ($item['priority'] === 'medium' ? 'bg-yellow-200 text-yellow-800' : 'bg-blue-200 text-blue-800')); ?>">
                            <?php echo e(ucfirst($item['priority'])); ?>

                        </span>
                        <span class="text-xs px-1.5 py-0.5 bg-gray-100 text-gray-600 rounded"><?php echo e($item['type']); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['auto_executable']): ?>
                        <span class="text-xs px-1.5 py-0.5 bg-green-100 text-green-700 rounded">Auto</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <p class="text-sm font-medium text-gray-900 mt-1"><?php echo e($item['title']); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item['description'])): ?>
                    <p class="text-xs text-gray-500 mt-0.5"><?php echo e($item['description']); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['auto_executable']): ?>
                <button class="px-2 py-1 text-xs bg-green-600 text-black rounded hover:bg-green-700 border border-green-800">Execute</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['execution'])): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="font-semibold text-gray-900 mb-2">Execution Results</h3>
        <div class="grid grid-cols-3 gap-3 text-sm">
            <div class="p-3 bg-gray-50 rounded-lg">
                <div class="text-lg font-bold text-gray-900"><?php echo e($improvement['execution']['total_planned'] ?? 0); ?></div>
                <div class="text-xs text-gray-500">Planned</div>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <div class="text-lg font-bold text-green-600"><?php echo e($improvement['execution']['executed'] ?? 0); ?></div>
                <div class="text-xs text-gray-500">Executed</div>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <div class="text-lg font-bold text-yellow-600"><?php echo e($improvement['execution']['skipped'] ?? 0); ?></div>
                <div class="text-xs text-gray-500">Skipped (needs manual)</div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['research']) || !empty($improvement['initial_audit'])): ?>
    <div class="flex gap-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['initial_audit'])): ?>
        <button @click="$wire.set('activeTab', 'audit')" class="px-3 py-2 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">View Initial Audit</button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($improvement['research'])): ?>
        <button @click="$wire.set('activeTab', 'research')" class="px-3 py-2 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">View Research</button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\anna-ai\_improvement-results.blade.php ENDPATH**/ ?>