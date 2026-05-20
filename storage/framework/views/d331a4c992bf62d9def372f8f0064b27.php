<div x-data="{ open: false }" @keydown.window.ctrl.k.prevent="open = true" @search-open.window="open = true">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="relative bg-white rounded-lg max-w-2xl w-full p-6">
                <input type="text" wire:model.live="search" placeholder="Search across all modules..." class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500" autofocus>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showResults): ?>
                    <div class="mt-4 space-y-2 max-h-64 overflow-y-auto">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e($result['url']); ?>" class="block p-3 hover:bg-gray-50 rounded-md">
                                <p class="text-sm font-medium text-gray-900"><?php echo e($result['name']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($result['type']); ?></p>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <div class="mt-4 text-xs text-gray-500">
                    Press ESC to close
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\shared\global-search.blade.php ENDPATH**/ ?>