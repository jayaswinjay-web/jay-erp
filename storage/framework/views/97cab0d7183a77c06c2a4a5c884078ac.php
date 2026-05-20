<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style='margin: 0; padding: 0; font-family: Inter, sans-serif; background-color: #f5f5f5;'>
    <table width="100%" cellpadding="0" cellspacing="0" style='background-color: #f5f5f5; padding: 20px 0;'>
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style='background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>
                    <tr>
                        <td style='padding: 30px; border-bottom: 1px solid #e5e5e5; text-align: center;'>
                            <h1 style='margin: 0; color: #0F4C81; font-size: 24px; font-family: Inter, sans-serif;'>JAY ERP</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style='padding: 30px; font-family: Inter, sans-serif;'>
                            <h2 style='margin: 0 0 20px 0; color: #333333; font-size: 20px; font-family: Inter, sans-serif;'>Payment Receipt</h2>
                            <p style='margin: 0 0 10px 0; color: #666666; font-size: 14px; font-family: Inter, sans-serif;'>Dear <?php echo e($client->name ?? 'Client'); ?>,</p>
                            <p style='margin: 0 0 20px 0; color: #666666; font-size: 14px; font-family: Inter, sans-serif;'>Thank you for your payment. Details below:</p>
                            <table width="100%" cellpadding="10" cellspacing="0" style='border: 1px solid #e5e5e5; border-radius: 4px; margin-bottom: 20px; font-family: Inter, sans-serif;'>
                                <tr>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #666666; font-size: 14px; width: 40%; font-family: Inter, sans-serif;'>Payment ID</td>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #333333; font-size: 14px; font-family: Inter, sans-serif;'><?php echo e($payment->id ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #666666; font-size: 14px; font-family: Inter, sans-serif;'>Payment Date</td>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #333333; font-size: 14px; font-family: Inter, sans-serif;'><?php echo e($payment->payment_date ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #666666; font-size: 14px; font-family: Inter, sans-serif;'>Invoice Number</td>
                                    <td style='border-bottom: 1px solid #e5e5e5; color: #333333; font-size: 14px; font-family: Inter, sans-serif;'><?php echo e($invoice->invoice_number ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td style='color: #666666; font-size: 14px; font-family: Inter, sans-serif;'>Amount Paid</td>
                                    <td style='color: #0F4C81; font-size: 16px; font-weight: bold; font-family: Inter, sans-serif;'>$<?php echo e(number_format($payment->amount ?? 0, 2)); ?></td>
                                </tr>
                            </table>
                            <a href="<?php echo e($url ?? '#'); ?>" style='display: inline-block; padding: 12px 24px; background-color: #0F4C81; color: #ffffff; text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: 500; font-family: Inter, sans-serif;'>View Receipt</a>
                        </td>
                    </tr>
                    <tr>
                        <td style='padding: 20px 30px; border-top: 1px solid #e5e5e5; text-align: center; color: #999999; font-size: 12px; font-family: Inter, sans-serif;'>
                            <p style='margin: 0; font-family: Inter, sans-serif;'>© <?php echo e(date('Y')); ?> JAY ERP. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH D:\jay erp\resources\views\mail\payment-receipt.blade.php ENDPATH**/ ?>