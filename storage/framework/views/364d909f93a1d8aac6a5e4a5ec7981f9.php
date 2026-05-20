<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .kpi { background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 8px; }
        .label { color: #666; font-size: 12px; }
        .value { font-size: 24px; font-weight: bold; color: #333; }
        .footer { margin-top: 30px; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <h2>Dashboard Report - <?php echo e($company->name); ?></h2>
    <p>Hello <?php echo e($user->name); ?>,</p>
    <p>Here is your scheduled dashboard report:</p>
    
    <div class="kpi">
        <div class="label">Total Revenue</div>
        <div class="value">$<?php echo e(number_format($kpis['total_revenue'] ?? 0, 2)); ?></div>
    </div>
    
    <div class="kpi">
        <div class="label">Net Profit</div>
        <div class="value" style="color: <?php echo e(($kpis['net_profit'] ?? 0) >= 0 ? '#10b981' : '#ef4444'); ?>">
            $<?php echo e(number_format($kpis['net_profit'] ?? 0, 2)); ?>

        </div>
    </div>
    
    <div class="kpi">
        <div class="label">Outstanding</div>
        <div class="value" style="color: #ef4444">$<?php echo e(number_format($kpis['outstanding'] ?? 0, 2)); ?></div>
    </div>
    
    <div class="kpi">
        <div class="label">Cash in Hand</div>
        <div class="value">$<?php echo e(number_format($kpis['cash_in_hand'] ?? 0, 2)); ?></div>
    </div>
    
    <div class="footer">
        <p>This is an automated report from JAY ERP.</p>
        <p>Login to view more details: <a href="<?php echo e(config('app.url')); ?>/dashboard">Dashboard</a></p>
    </div>
</body>
</html>
<?php /**PATH D:\jay erp\resources\views\emails\dashboard-report.blade.php ENDPATH**/ ?>