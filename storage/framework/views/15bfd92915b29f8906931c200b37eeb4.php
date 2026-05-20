<div class="flex h-[calc(100vh-3rem)] bg-gray-50" x-data="annaChat" x-init="init()">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSidebar): ?>
    <div class="w-64 bg-white border-r border-gray-200 flex flex-col shrink-0">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-900">Anna AI</h2>
                <span class="text-xs text-gray-500"><?php echo e($stats['total_conversations'] ?? 0); ?> chats</span>
            </div>
            <button wire:click="newConversation" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Chat
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-2 space-y-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <button wire:click="selectConversation('<?php echo e($conv['id']); ?>')"
                    class="w-full text-left px-3 py-2 rounded-lg text-sm transition-colors <?php echo e(($activeConversation['id'] ?? '') === $conv['id'] ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100'); ?>">
                <div class="truncate font-medium"><?php echo e($conv['title']); ?></div>
                <div class="flex items-center justify-between mt-0.5">
                    <span class="text-xs text-gray-500"><?php echo e($conv['updated_at']); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($conv['message_count']); ?> msgs</span>
                </div>
            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-8 text-gray-400 text-sm">No conversations yet</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="p-3 border-t border-gray-200">
            <a href="<?php echo e(route('anna-ai.settings')); ?>" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.325-1.325 1.714-2.317 3.175-2.317 1.461 0 2.85 1.092 3.175 2.317M12 2v4m0 12v4M4.317 10.325c1.325-.325 2.317-1.714 2.317-3.175 0-1.461-1.092-2.85-2.317-3.175M2 12h4m12 0h4"></path></svg>
                Settings
            </a>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 bg-white border-b border-gray-200 shrink-0">
            <div class="flex items-center gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSidebar): ?>
                <button wire:click="toggleSidebar" class="p-1.5 rounded-lg hover:bg-gray-100">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-900"><?php echo e($activeConversation['title'] ?? 'Anna AI - New Chat'); ?></h2>
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        <span class="text-xs text-gray-500">Online</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($messages) > 0): ?>
                <button wire:click="clearChat" class="p-2 rounded-lg hover:bg-gray-100 text-gray-500" title="Clear chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($activeConversation['id'])): ?>
                <button wire:click="deleteConversation('<?php echo e($activeConversation['id']); ?>')" class="p-2 rounded-lg hover:bg-red-50 text-red-500" title="Delete conversation">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto px-4 py-6" id="msgContainer">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($messages) === 0): ?>
            <div class="max-w-xl mx-auto text-center pt-12">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
                <h1 class="text-xl font-bold text-gray-900 mb-2">Ask me anything</h1>
                <p class="text-gray-500 text-sm mb-6">I can help with sales, finance, inventory, HR, projects, manufacturing data, generate charts, and more.</p>
                <div class="grid grid-cols-2 gap-2 text-left">
                    <button wire:click="$set('message', 'What is our revenue this month?')" class="p-3 bg-white rounded-xl border border-gray-200 hover:border-indigo-300 hover:shadow-sm transition-all text-xs text-gray-700">"What is our revenue this month?"</button>
                    <button wire:click="$set('message', 'Show me a chart of monthly revenue')" class="p-3 bg-white rounded-xl border border-gray-200 hover:border-purple-300 hover:shadow-sm transition-all text-xs text-gray-700">"Show me a chart of monthly revenue"</button>
                    <button wire:click="$set('message', 'Go to invoices')" class="p-3 bg-white rounded-xl border border-gray-200 hover:border-green-300 hover:shadow-sm transition-all text-xs text-gray-700">"Go to invoices"</button>
                    <button wire:click="$set('message', 'How many employees do we have?')" class="p-3 bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all text-xs text-gray-700">"How many employees do we have?"</button>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex <?php echo e($msg['role'] === 'user' ? 'justify-end' : 'justify-start'); ?> mb-4">
                <div class="max-w-2xl">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($msg['role'] === 'user'): ?>
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl rounded-tr-sm px-4 py-3 text-sm"><?php echo e($msg['content']); ?></div>
                    <?php else: ?>
                    <div class="flex items-start gap-2">
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        </div>
                        <div>
                            <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm border border-gray-100 text-sm text-gray-800 whitespace-pre-line"><?php echo e($msg['content']); ?></div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($msg['chart_data'])): ?>
                            <div class="bg-white rounded-xl p-3 mt-2 shadow-sm border border-gray-200">
                                <canvas class="anna-chart" data-chart='<?php echo json_encode($msg['chart_data'], 15, 512) ?>' style="max-height:280px;"></canvas>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($msg['action_result']) && isset($msg['action_result']['url'])): ?>
                            <div class="mt-2">
                                <a href="<?php echo e($msg['action_result']['url']); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700">
                                    Go to <?php echo e($msg['action_result']['name']); ?>

                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isLoading): ?>
            <div class="flex justify-start mb-4">
                <div class="flex items-start gap-2">
                    <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm border border-gray-100 flex gap-1">
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                    </div>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Input -->
        <div class="border-t border-gray-200 bg-white px-4 py-3 shrink-0">
            <div class="max-w-3xl mx-auto">
                <form wire:submit="sendMessage" class="flex items-end gap-2">
                    <div class="flex-1">
                        <textarea
                            id="annaInput"
                            wire:model.live.debounce.250ms="message"
                            rows="1"
                            placeholder="Type your message..."
                            class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white resize-none"
                        ></textarea>
                    </div>
                    <button type="submit" wire:loading.attr="disabled" wire:target="sendMessage" class="p-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0">
                        <svg wire:loading.remove wire:target="sendMessage" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        <svg wire:loading wire:target="sendMessage" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </button>
                </form>
                <div class="mt-1.5 text-center text-xs text-gray-400">Press Enter to send, Shift+Enter for new line</div>
            </div>
        </div>
    </div>
</div>

<script>
window.annaChat = {
    init() {
        this.bindInput();
        this.scrollBottom();
        this.bindFormSubmit();
    },
    bindFormSubmit() {
        var form = document.querySelector('form[wire\\:submit="sendMessage"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                var textarea = document.getElementById('annaInput');
                if (textarea && !textarea.value.trim()) {
                    e.preventDefault();
                    return;
                }
            });
        }
    },
    bindInput() {
        var el = document.getElementById('annaInput');
        if (!el) return;
        el.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                var form = el.closest('form');
                if (form) {
                    var textarea = document.getElementById('annaInput');
                    if (textarea && textarea.value.trim()) {
                        form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                    }
                }
            }
        });
        el.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
        setTimeout(function() { el.focus(); }, 100);
    },
    scrollBottom() {
        var c = document.getElementById('msgContainer');
        if (c) setTimeout(function() { c.scrollTop = c.scrollHeight; }, 50);
    }
};

document.addEventListener('livewire:init', function() {
    setTimeout(function() { window.annaChat.init(); }, 200);
    renderAnnaCharts();
});

Livewire.on('anna-sent', function() {
    setTimeout(function() { window.annaChat.scrollBottom(); }, 100);
});

function renderAnnaCharts() {
    if (typeof Chart === 'undefined') return;
    document.querySelectorAll('.anna-chart').forEach(function(canvas) {
        if (!canvas._done) {
            try {
                canvas._done = true;
                new Chart(canvas.getContext('2d'), JSON.parse(canvas.dataset.chart));
            } catch(e) {}
        }
    });
}
</script>
<?php /**PATH D:\jay erp\resources\views\livewire\anna-ai\chat.blade.php ENDPATH**/ ?>