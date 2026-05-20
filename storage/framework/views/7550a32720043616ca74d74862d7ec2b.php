<div x-data="{ open: false }" class="relative" @click.outside="open = false">
    <button @click="open = !open" class="relative p-2 text-white hover:text-blue-200 focus:outline-none">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4 1.4c-.6.6-.6 1.6 0 2.2l4.6 4.6c.6.6 1.6.6 2.2 0l4.6-4.6c.6-.6.6-1.6 0-2.2L20 17m-1-1c-.5-.5-1.2-.7-1.9-.7H5c-.7 0-1.4.2-1.9.7L2.4 19.1c-.6.6-.6 1.6 0 2.2L7 26c.6.6 1.6.6 2.2 0L14 19.6c.6-.6.6-1.6 0-2.2l-1.4-1.4zm-5-3a2 2 0 11-4 0 2 2 0 014 0zm-7-3a4 4 0 118-8 0 4 4 0 018 0z"/>
        </svg>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?php echo e($unreadCount); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
    
    <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg border border-gray-200 z-50">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
        </div>
        <div class="max-h-64 overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 border-b border-gray-100 hover:bg-gray-50 <?php echo e($notification['read'] ? 'opacity-60' : ''); ?>">
                    <p class="text-sm text-gray-900"><?php echo e($notification['title'] ?? 'Notification'); ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?php echo e($notification['message']); ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?php echo e($notification['time']); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification['read']): ?>
                        <button wire:click="markAsRead({{ $notification['id'] })" class="text-xs text-blue-600 hover:text-blue-800 mt-1">Mark as read</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-4 text-center text-sm text-gray-500">
                    No notifications yet.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\shared\notifications.blade.php ENDPATH**/ ?>