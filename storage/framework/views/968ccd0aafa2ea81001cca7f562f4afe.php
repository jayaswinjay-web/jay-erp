<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Password - JAY ERP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        .card { background: #FFFFFF; border-radius: 6px; border: 1px solid #E2E8F0; max-width: 400px; width: 100%; padding: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-input { border: 1px solid #E2E8F0; border-radius: 6px; height: 36px; padding: 0 12px; font-size: 14px; font-weight: 500; width: 100%; }
        .form-input:focus { outline: none; border-color: #0F4C81; box-shadow: 0 0 0 2px rgba(15,76,129,0.1); }
        .btn-primary { background-color: #0F4C81; color: white; height: 36px; border-radius: 6px; font-size: 14px; font-weight: 500; width: 100%; border: none; cursor: pointer; transition: background-color 0.2s; }
        .btn-primary:hover { background-color: #1E293B; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="card">
        <div class="flex justify-center mb-6">
            <svg width="48" height="48" viewBox="0 0 40 40" fill="none">
                <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
            </svg>
        </div>
        <h2 class="text-2xl font-semibold text-center text-[#1E293B] mb-2">Confirm Password</h2>
        <p class="text-sm text-center text-gray-500 mb-6">This is a sensitive action. Please confirm your password to continue.</p>
        <form method="POST" action="<?php echo e(route('password.confirm')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-[#1E293B] mb-1">Password</label>
                <input id="password" type="password" name="password" class="form-input" required>
            </div>
            <button type="submit" class="btn-primary">Confirm</button>
        </form>
    </div>
</body>
</html><?php /**PATH D:\jay erp\resources\views\auth\confirm-password.blade.php ENDPATH**/ ?>