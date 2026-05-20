<?php $__env->startSection('title', $data['summary']['report_name'] ?? 'Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?php echo e($data['summary']['report_name'] ?? 'Report'); ?></h1>
            <p class="text-sm text-gray-500 mt-1">Generated on <?php echo e(now()->format('F d, Y H:i')); ?></p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="<?php echo e(route('reports.export-pdf')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="report_type" value="<?php echo e(request('report_type')); ?>">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Export PDF</button>
            </form>
            <form method="POST" action="<?php echo e(route('reports.export-excel')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="report_type" value="<?php echo e(request('report_type')); ?>">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">Export Excel</button>
            </form>
            <a href="<?php echo e(route('reports.index')); ?>" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Back to Reports</a>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['error'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg"><?php echo e($data['error']); ?></div>
    <?php else: ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['summary'])): ?>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data['summary']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!in_array($key, ['report_name'])): ?>
                <div class="bg-white rounded-lg border border-gray-200 p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(Str::title(str_replace('_', ' ', $key))); ?></p>
                    <p class="text-xl font-bold text-gray-900 mt-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_float($value) || is_double($value)): ?>
                            $<?php echo e(number_format($value, 2)); ?>

                        <?php else: ?>
                            <?php echo e($value); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['invoices'])): ?>
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Invoices</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Invoice #</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Paid</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data['invoices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-indigo-600"><?php echo e($invoice->invoice_number); ?></td>
                        <td class="px-4 py-2 text-sm text-gray-600"><?php echo e($invoice->customer?->company_name ?? '-'); ?></td>
                        <td class="px-4 py-2 text-sm text-gray-600"><?php echo e($invoice->invoice_date?->format('M d, Y') ?? '-'); ?></td>
                        <td class="px-4 py-2 text-sm text-right font-medium">$<?php echo e(number_format($invoice->total, 2)); ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($invoice->paid_amount, 2)); ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($invoice->balance_due, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">No invoices found</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['bills'])): ?>
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Bills</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Bill #</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Vendor</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data['bills']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-indigo-600"><?php echo e($bill->bill_number); ?></td>
                        <td class="px-4 py-2 text-sm text-gray-600"><?php echo e($bill->vendor?->name ?? '-'); ?></td>
                        <td class="px-4 py-2 text-sm text-gray-600"><?php echo e($bill->bill_date?->format('M d, Y') ?? '-'); ?></td>
                        <td class="px-4 py-2 text-sm text-right font-medium">$<?php echo e(number_format($bill->total, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No bills found</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['products'])): ?>
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Products</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">SKU</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data['products']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-gray-900"><?php echo e($product->name); ?></td>
                        <td class="px-4 py-2 text-sm text-gray-600"><?php echo e($product->sku ?? '-'); ?></td>
                        <td class="px-4 py-2 text-sm text-right"><?php echo e($product->current_stock ?? 0); ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($product->unit_price ?? 0, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No products found</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($data['projects'])): ?>
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden mt-6">
            <h3 class="text-lg font-semibold text-gray-900 px-4 py-3 border-b border-gray-200">Projects</h3>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Project</th>
                        <th class="text-left px-4 py-2 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Budget</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Expenses</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Billed</th>
                        <th class="text-right px-4 py-2 text-xs font-medium text-gray-500 uppercase">Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data['projects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2 text-sm font-medium text-gray-900"><?php echo e($projectData['project']->name ?? '-'); ?></td>
                        <td class="px-4 py-2"><?php if (isset($component)) { $__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-badge','data' => ['status' => $projectData['project']->status ?? 'draft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($projectData['project']->status ?? 'draft')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e)): ?>
<?php $attributes = $__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e; ?>
<?php unset($__attributesOriginalebd2d678d3425dedbc4ba1af3b520a2e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e)): ?>
<?php $component = $__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e; ?>
<?php unset($__componentOriginalebd2d678d3425dedbc4ba1af3b520a2e); ?>
<?php endif; ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($projectData['project']->budget ?? 0, 2)); ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($projectData['total_expenses'] ?? 0, 2)); ?></td>
                        <td class="px-4 py-2 text-sm text-right">$<?php echo e(number_format($projectData['total_billed'] ?? 0, 2)); ?></td>
                        <td class="px-4 py-2 text-sm text-right font-medium <?php echo e(($projectData['profitability'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600'); ?>">$<?php echo e(number_format($projectData['profitability'] ?? 0, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">No projects found</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\reports\view.blade.php ENDPATH**/ ?>