<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice <?php echo e($invoice->invoice_number); ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { width: 100%; margin-bottom: 30px; }
        .company-logo { max-height: 80px; }
        .invoice-title { font-size: 24px; font-weight: bold; color: #333; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .bill-to { background: #f5f5f5; padding: 15px; border-radius: 5px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th { background: #333; color: #fff; padding: 10px; text-align: left; }
        .items-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .totals { width: 300px; margin-left: auto; }
        .totals td { padding: 5px; }
        .total-row { font-weight: bold; font-size: 14px; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="50%">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($company->logo): ?>
                    <img src="<?php echo e(public_path($company->logo)); ?>" class="company-logo">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h2><?php echo e($company->name); ?></h2>
                <div><?php echo e($company->address_line1); ?></div>
                <div><?php echo e($company->address_line2); ?></div>
                <div><?php echo e($company->city); ?>, <?php echo e($company->state); ?> <?php echo e($company->postal_code); ?></div>
                <div><?php echo e($company->country); ?></div>
                <div>Phone: <?php echo e($company->phone); ?></div>
                <div>Email: <?php echo e($company->email); ?></div>
            </td>
            <td width="50%" align="right">
                <div class="invoice-title">INVOICE</div>
                <div style="margin-top: 20px;">
                    <strong>Invoice #:</strong> <?php echo e($invoice->invoice_number); ?><br>
                    <strong>Date:</strong> <?php echo e($invoice->invoice_date->format('M d, Y')); ?><br>
                    <strong>Due Date:</strong> <?php echo e($invoice->due_date->format('M d, Y')); ?><br>
                    <strong>Status:</strong> <?php echo e(ucfirst($invoice->status)); ?>

                </div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td width="50%">
                <div class="bill-to">
                    <strong>BILL TO:</strong><br>
                    <strong><?php echo e($invoice->customer->company_name); ?></strong><br>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->customer->contact_person): ?>
                        <?php echo e($invoice->customer->contact_person); ?><br>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->customer->billing_address_line1): ?>
                        <?php echo e($invoice->customer->billing_address_line1); ?><br>
                        <?php echo e($invoice->customer->billing_address_line2); ?><br>
                        <?php echo e($invoice->customer->billing_city); ?>, <?php echo e($invoice->customer->billing_state); ?> <?php echo e($invoice->customer->billing_postal_code); ?><br>
                        <?php echo e($invoice->customer->billing_country); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </td>
            <td width="50%"></td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Tax %</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($item->description); ?></td>
                    <td><?php echo e(number_format($item->quantity, 2)); ?></td>
                    <td><?php echo e(number_format($item->unit_price, 2)); ?></td>
                    <td><?php echo e(number_format($item->tax_percent, 2)); ?>%</td>
                    <td><?php echo e(number_format($item->quantity * $item->unit_price * (1 + $item->tax_percent/100), 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td><strong>Subtotal:</strong></td>
            <td align="right"><?php echo e(number_format($invoice->subtotal, 2)); ?></td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->discount > 0): ?>
        <tr>
            <td><strong>Discount:</strong></td>
            <td align="right">-<?php echo e(number_format($invoice->discount, 2)); ?></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <tr>
            <td><strong>Tax:</strong></td>
            <td align="right"><?php echo e(number_format($invoice->tax_amount, 2)); ?></td>
        </tr>
        <tr class="total-row">
            <td><strong>TOTAL:</strong></td>
            <td align="right"><?php echo e(number_format($invoice->total, 2)); ?></td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->notes): ?>
        <div style="margin-top: 30px;">
            <strong>Notes:</strong><br>
            <?php echo nl2br(e($invoice->notes)); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoice->terms): ?>
        <div style="margin-top: 15px;">
            <strong>Terms & Conditions:</strong><br>
            <?php echo nl2br(e($invoice->terms)); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="footer">
        <table width="100%">
            <tr>
                <td><?php echo e($company->name); ?> | <?php echo e($company->email); ?> | <?php echo e($company->phone); ?></td>
                <td align="right">Page <?php echo e($page ?? 1); ?> of <?php echo e($totalPages ?? 1); ?></td>
            </tr>
        </table>
    </div>
</body>
</html>
<?php /**PATH D:\jay erp\resources\views\pdf\invoice.blade.php ENDPATH**/ ?>