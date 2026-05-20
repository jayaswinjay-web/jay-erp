<div class="flex-1 flex flex-col min-h-0">
    <!-- Header with session management -->
    <div class="flex items-center justify-between px-3 py-2 border-b border-gray-100 shrink-0">
        <div class="flex items-center gap-2 min-w-0">
            <button wire:click="$toggle('showSessionList')" class="p-1 rounded hover:bg-gray-100 transition-colors flex-shrink-0" title="Sessions">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div class="min-w-0">
                <span class="text-sm font-semibold text-gray-900 block truncate"><?php echo e($conversationTitle ?: 'Agent'); ?></span>
                <span class="text-[10px] text-green-600 font-medium">active</span>
            </div>
        </div>
        <div class="flex items-center gap-1">
            <button wire:click="newConversation" class="p-1 rounded hover:bg-gray-100 transition-colors" title="New session">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </button>
            <button @click="window.dispatchEvent(new CustomEvent('anna-agent-close'))" class="p-1 rounded hover:bg-gray-100 transition-colors" title="Close">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <!-- Session List -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSessionList): ?>
    <div class="border-b border-gray-100 bg-gray-50 max-h-48 overflow-y-auto">
        <div class="px-2 py-1.5 space-y-0.5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-1 px-2 py-1.5 rounded-md hover:bg-white cursor-pointer group <?php echo e($conv['id'] === $conversationId ? 'bg-white' : ''); ?>">
                <button wire:click="switchConversation('<?php echo e($conv['id']); ?>')" class="flex-1 text-left min-w-0">
                    <span class="text-xs text-gray-700 block truncate"><?php echo e($conv['title']); ?></span>
                    <span class="text-[10px] text-gray-400"><?php echo e($conv['updated_at']); ?></span>
                </button>
                <button wire:click="deleteConversation('<?php echo e($conv['id']); ?>')" class="p-0.5 rounded hover:bg-red-100 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                    <svg class="w-3 h-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-xs text-gray-400 px-2 py-2 text-center">No previous sessions</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Messages (absolute positioned to guarantee constrained height) -->
    <div class="flex-1 relative min-h-0">
        <div class="absolute inset-0 overflow-y-auto" id="annaAgentMessages" x-data x-init="setTimeout(() => $el.scrollTop = $el.scrollHeight, 50)">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($messages) === 0): ?>
            <div class="flex flex-col items-center justify-center h-full text-center px-6">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center mb-3">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
                <p class="text-xs text-gray-500 mb-4 max-w-xs">Ask me to do anything in JAY ERP — create records, query data, navigate, or run autonomous tasks.</p>
                <div class="w-full space-y-1">
                    <button wire:click="$set('message', 'Show me this month revenue')" class="w-full text-left px-3 py-2 bg-gray-50 hover:bg-indigo-50 rounded-lg text-xs text-gray-600 hover:text-indigo-700 transition-colors border border-gray-100 hover:border-indigo-200 font-medium">Show me this month revenue</button>
                    <button wire:click="$set('message', 'Create a new customer John Doe')" class="w-full text-left px-3 py-2 bg-gray-50 hover:bg-indigo-50 rounded-lg text-xs text-gray-600 hover:text-indigo-700 transition-colors border border-gray-100 hover:border-indigo-200 font-medium">Create a new customer</button>
                    <button wire:click="$set('message', 'Go to invoices page')" class="w-full text-left px-3 py-2 bg-gray-50 hover:bg-indigo-50 rounded-lg text-xs text-gray-600 hover:text-indigo-700 transition-colors border border-gray-100 hover:border-indigo-200 font-medium">Go to invoices page</button>
                    <button wire:click="$set('message', 'Run an audit')" class="w-full text-left px-3 py-2 bg-gray-50 hover:bg-indigo-50 rounded-lg text-xs text-gray-600 hover:text-indigo-700 transition-colors border border-gray-100 hover:border-indigo-200 font-medium">Run an audit</button>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($msg['role'] === 'user'): ?>
            <div class="px-4 py-3 border-b border-gray-50">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-medium text-gray-900">You</span>
                </div>
                <p class="text-sm text-gray-700 leading-relaxed"><?php echo e($msg['content']); ?></p>
            </div>
            <?php else: ?>
            <div class="px-4 py-3 border-b border-gray-50">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-semibold text-indigo-600">Anna AI</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($msg['provider']) && $msg['provider'] !== 'Action Executor' && $msg['provider'] !== 'System'): ?>
                    <span class="text-[10px] text-gray-300">via <?php echo e($msg['provider']); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div>
                    <div class="text-sm text-gray-700 leading-relaxed prose-sm max-w-none"><?php echo Str::markdown($msg['content']); ?></div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($msg['chart_data'])): ?>
                    <div class="mt-2 p-2 bg-white rounded-lg border border-gray-200">
                        <canvas class="anna-agent-chart" data-chart='<?php echo json_encode($msg['chart_data'], 15, 512) ?>' style="max-height:180px;"></canvas>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($msg['actions'])): ?>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $msg['actions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 rounded-md text-xs text-gray-600 border border-gray-200">
                            <svg class="w-3 h-3 <?php echo e(($action['status'] ?? '') === 'completed' ? 'text-green-500' : 'text-gray-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($action['status'] ?? '') === 'completed'): ?>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                <?php else: ?>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </svg>
                            <span class="capitalize"><?php echo e($action['type']); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($action['module'])): ?>
                            <span class="text-gray-400">· <?php echo e($action['module']); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div wire:loading wire:target="sendMessage" class="absolute bottom-0 left-0 right-0 px-4 py-4 border-t border-gray-100 bg-white z-10">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-semibold text-indigo-600">Anna AI</span>
                <span class="text-[10px] text-gray-400">thinking...</span>
            </div>
            <div class="flex gap-1.5 mt-1">
                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
            </div>
        </div>
    </div>

    <!-- Input -->
    <div class="border-t border-gray-100 bg-white px-3 py-3 shrink-0">
        <form wire:submit="sendMessage">
            <div class="flex items-end gap-2 bg-white border border-gray-300 rounded-lg px-3 py-2 focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500 transition-all shadow-sm">
                <textarea
                    id="annaAgentInput"
                    wire:model="message"
                    rows="1"
                    placeholder="Ask the agent to do something..."
                    class="flex-1 bg-transparent text-sm text-gray-900 placeholder-gray-400 border-0 outline-none resize-none p-0 focus:ring-0 leading-relaxed"
                    style="min-height:22px;max-height:120px"
                    x-data="{ resize() { $el.style.height = '22px'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px' } }"
                    x-init="$el.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); $el.form.requestSubmit(); } }); $el.addEventListener('input', resize); resize()"
                ></textarea>
                <button type="submit" wire:loading.attr="disabled" wire:target="sendMessage" class="p-1 rounded text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 disabled:opacity-30 flex-shrink-0 transition-colors">
                    <svg wire:loading.remove wire:target="sendMessage" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"></path></svg>
                    <svg wire:loading wire:target="sendMessage" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </button>
            </div>
        </form>
    </div>

        <?php
        $__scriptKey = '2919188182-0';
        ob_start();
    ?>
    document.addEventListener('livewire:navigated', function() {
        setTimeout(function() {
            var c = document.getElementById('annaAgentMessages');
            if (c) c.scrollTop = c.scrollHeight;
        }, 100);
    });

    Livewire.on('anna-agent-response', function() {
        setTimeout(function() {
            var c = document.getElementById('annaAgentMessages');
            if (c) c.scrollTop = c.scrollHeight;
            renderAnnaAgentCharts();
        }, 150);
    });

    function renderAnnaAgentCharts() {
        if (typeof Chart === 'undefined') return;
        document.querySelectorAll('.anna-agent-chart').forEach(function(canvas) {
            if (!canvas._done) {
                try {
                    canvas._done = true;
                    new Chart(canvas.getContext('2d'), JSON.parse(canvas.dataset.chart));
                } catch(e) {}
            }
        });
    }
        <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\anna-ai\agent-panel.blade.php ENDPATH**/ ?>