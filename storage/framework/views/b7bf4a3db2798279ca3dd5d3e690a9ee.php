<?php $__env->startSection('title', 'Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Settings</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="/settings/company/edit" class="card shadow-sm hover:shadow-md transition-shadow block p-6 border border-slate-200 hover:border-indigo-300">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Company Settings</h3>
            <p class="text-sm text-slate-500">Configure your company details, branding, and preferences</p>
        </a>
        
        <a href="/settings/users" class="card shadow-sm hover:shadow-md transition-shadow block p-6 border border-slate-200 hover:border-indigo-300">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Users</h3>
            <p class="text-sm text-slate-500">Manage users and their access</p>
        </a>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('Super Admin')): ?>
        <a href="/settings/roles" class="card shadow-sm hover:shadow-md transition-shadow block p-6 border border-slate-200 hover:border-indigo-300">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Roles & Permissions</h3>
            <p class="text-sm text-slate-500">Configure roles and permissions for your team</p>
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        
        <a href="/settings/email/edit" class="card shadow-sm hover:shadow-md transition-shadow block p-6 border border-slate-200 hover:border-indigo-300">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Email Settings</h3>
            <p class="text-sm text-slate-500">Configure email templates and notifications</p>
        </a>
        
        <a href="/settings/audit-log" class="card shadow-sm hover:shadow-md transition-shadow block p-6 border border-slate-200 hover:border-indigo-300">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Audit Log</h3>
            <p class="text-sm text-slate-500">View activity and security logs</p>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\settings\index.blade.php ENDPATH**/ ?>