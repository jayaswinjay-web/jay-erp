<div class="space-y-6">
    <!-- Status Bar -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusMessage): ?>
    <div class="px-4 py-3 rounded-lg <?php echo e(str_contains($statusMessage, 'failed') ? 'bg-red-50 border border-red-200 text-red-700' : 'bg-green-50 border border-green-200 text-green-700'); ?> flex items-center justify-between">
        <span class="text-sm font-medium"><?php echo e($statusMessage); ?></span>
        <button wire:click="$set('statusMessage', '')" class="text-sm font-medium opacity-70 hover:opacity-100">&times;</button>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isRunning): ?>
    <div class="px-4 py-3 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 flex items-center gap-3">
        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
        <span class="text-sm font-medium">Processing... This may take a moment.</span>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-gray-900"><?php echo e($stats['total'] ?? 0); ?></div>
            <div class="text-xs text-gray-500 mt-1">Total Tasks</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-yellow-600"><?php echo e($stats['running'] ?? 0); ?></div>
            <div class="text-xs text-gray-500 mt-1">Running</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-green-600"><?php echo e($stats['completed'] ?? 0); ?></div>
            <div class="text-xs text-gray-500 mt-1">Completed</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-red-600"><?php echo e($stats['failed'] ?? 0); ?></div>
            <div class="text-xs text-gray-500 mt-1">Failed</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-3">
        <button wire:click="runAudit" wire:loading.attr="disabled" class="px-4 py-2 bg-blue-600 text-black text-sm font-medium rounded-lg hover:bg-blue-700 border border-blue-800 disabled:opacity-50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Run Audit
        </button>
        <button wire:click="runResearch" wire:loading.attr="disabled" class="px-4 py-2 bg-indigo-600 text-black text-sm font-medium rounded-lg hover:bg-indigo-700 border border-indigo-800 disabled:opacity-50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            Research Competitors
        </button>
        <button wire:click="runFullCycle" wire:loading.attr="disabled" class="px-4 py-2 bg-green-600 text-black text-sm font-medium rounded-lg hover:bg-green-700 border border-green-800 disabled:opacity-50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Full Auto-Improvement Cycle
        </button>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex gap-6">
            <button wire:click="$set('activeTab', 'tasks')" class="pb-3 text-sm font-medium border-b-2 transition-colors <?php echo e($activeTab === 'tasks' ? 'text-indigo-600 border-indigo-600' : 'text-gray-500 border-transparent hover:text-gray-700'); ?>">Tasks</button>
            <button wire:click="$set('activeTab', 'audit')" class="pb-3 text-sm font-medium border-b-2 transition-colors <?php echo e($activeTab === 'audit' ? 'text-indigo-600 border-indigo-600' : 'text-gray-500 border-transparent hover:text-gray-700'); ?>">Audit Reports</button>
            <button wire:click="$set('activeTab', 'research')" class="pb-3 text-sm font-medium border-b-2 transition-colors <?php echo e($activeTab === 'research' ? 'text-indigo-600 border-indigo-600' : 'text-gray-500 border-transparent hover:text-gray-700'); ?>">Research</button>
            <button wire:click="$set('activeTab', 'improvements')" class="pb-3 text-sm font-medium border-b-2 transition-colors <?php echo e($activeTab === 'improvements' ? 'text-indigo-600 border-indigo-600' : 'text-gray-500 border-transparent hover:text-gray-700'); ?>">Improvements</button>
        </nav>
    </div>

    <!-- Tab Content -->
    <div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'tasks'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($recentTasks) > 0): ?>
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Type</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Title</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $recentTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 cursor-pointer" wire:click="viewTask(<?php echo e($task['id']); ?>)">
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded <?php echo e($task['type'] === 'audit' ? 'bg-blue-100 text-blue-700' : ($task['type'] === 'research' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700')); ?>">
                                    <?php echo e(ucfirst($task['type'])); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-900 font-medium"><?php echo e($task['title']); ?></td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded <?php echo e($task['status'] === 'completed' ? 'bg-green-100 text-green-700' : ($task['status'] === 'failed' ? 'bg-red-100 text-red-700' : ($task['status'] === 'running' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600'))); ?>">
                                    <?php echo e(ucfirst($task['status'])); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-500 text-xs"><?php echo e(\Carbon\Carbon::parse($task['created_at'])->diffForHumans()); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <p class="text-sm font-medium">No tasks yet</p>
                <p class="text-xs mt-1">Run an audit or research to see tasks here.</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php elseif($activeTab === 'audit'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastAudit): ?>
                <?php echo $__env->make('livewire.anna-ai._audit-results', ['audit' => $lastAudit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <p class="text-sm font-medium">No audit data</p>
                <p class="text-xs mt-1">Click "Run Audit" to scan the system.</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php elseif($activeTab === 'research'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastResearch): ?>
                <?php echo $__env->make('livewire.anna-ai._research-results', ['research' => $lastResearch], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <p class="text-sm font-medium">No research data</p>
                <p class="text-xs mt-1">Click "Research Competitors" to analyze the market.</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php elseif($activeTab === 'improvements'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastImprovement): ?>
                <?php echo $__env->make('livewire.anna-ai._improvement-results', ['improvement' => $lastImprovement], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <p class="text-sm font-medium">No improvement data</p>
                <p class="text-xs mt-1">Click "Full Auto-Improvement Cycle" to start.</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\anna-ai\agent-dashboard.blade.php ENDPATH**/ ?>