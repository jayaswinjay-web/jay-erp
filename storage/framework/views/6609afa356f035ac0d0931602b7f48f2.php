<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
$companyId = session('active_company_id');
$company = \App\Models\Company::find($companyId);
$user = auth()->user();
$employee = \App\Models\Employee::where('company_id', $companyId)->where('user_id', $user->id)->first();
$department = $employee?->department;

// Greeting based on time
$hour = now()->hour;
if ($hour < 12) $greeting = 'Good morning';
elseif ($hour < 17) $greeting = 'Good afternoon';
else $greeting = 'Good evening';
?>

<div class="p-6">
    <!-- Greeting Banner -->
    <div class="bg-gradient-to-r from-[#0F4C81] to-[#1a6b9c] rounded-lg p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold"><?php echo e($greeting); ?>, <?php echo e($user->name); ?>!</h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company): ?>
        <p class="mt-2 text-blue-100"><?php echo e($company->name); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee && $department): ?>
        <p class="text-blue-100 text-sm"><?php echo e($department->name); ?> Department</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company): ?>
    <!-- KPIs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
            <div class="text-sm text-gray-500">Total Revenue</div>
            <div class="text-2xl font-bold text-gray-800">
                $<?php echo e(number_format(\App\Models\Payment::where('company_id', $company->id)->sum('amount') ?? 0, 2)); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
            <div class="text-sm text-gray-500">Pending Invoices</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Invoice::where('company_id', $company->id)->whereIn('status', ['sent', 'overdue'])->count()); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
            <div class="text-sm text-gray-500">Open Leads</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Lead::where('company_id', $company->id)->whereNotIn('status', ['won', 'lost'])->count()); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
            <div class="text-sm text-gray-500">Total Employees</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Employee::where('company_id', $company->id)->count()); ?>

            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-orange-500">
            <div class="text-sm text-gray-500">Sales Orders</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\SalesOrder::where('company_id', $company->id)->count()); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-teal-500">
            <div class="text-sm text-gray-500">Customers</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Customer::where('company_id', $company->id)->count()); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
            <div class="text-sm text-gray-500">Vendors</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Vendor::where('company_id', $company->id)->count()); ?>

            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-indigo-500">
            <div class="text-sm text-gray-500">Products</div>
            <div class="text-2xl font-bold text-gray-800">
                <?php echo e(\App\Models\Product::where('company_id', $company->id)->count()); ?>

            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Invoices</h3>
            <?php ($invoices = \App\Models\Invoice::where('company_id', $company->id)->latest()->limit(5)->get()); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoices->count()): ?>
            <ul class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex justify-between text-sm">
                    <span><?php echo e($invoice->invoice_number); ?></span>
                    <span class="<?php echo e($invoice->status === 'paid' ? 'text-green-600' : 'text-yellow-600'); ?>"><?php echo e($invoice->status); ?></span>
                    <span>$<?php echo e(number_format($invoice->total, 2)); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
            <?php else: ?>
            <p class="text-gray-500 text-sm">No invoices yet</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Leads</h3>
            <?php ($leads = \App\Models\Lead::where('company_id', $company->id)->latest()->limit(5)->get()); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leads->count()): ?>
            <ul class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex justify-between text-sm">
                    <span><?php echo e($lead->name); ?></span>
                    <span class="text-gray-500"><?php echo e($lead->status); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
            <?php else: ?>
            <p class="text-gray-500 text-sm">No leads yet</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
        <p>No company found. Session company_id: <?php echo e($companyId ?? 'none'); ?></p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\dashboard\simple.blade.php ENDPATH**/ ?>