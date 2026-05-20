<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'JAY ERP - Business Management Software'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'JAY ERP - Unified business management software for growing businesses. Manage sales, inventory, finance, HR, and more in one platform.'); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'jay-slate': '#1E293B',
                        'jay-accent': '#0F4C81',
                        'jay-gray': '#64748B',
                        'jay-light': '#F8FAFC',
                        'jay-border': '#E2E8F0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Styles -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        .form-input { border: 1px solid #E2E8F0; border-radius: 6px; height: 36px; padding: 0 12px; font-size: 14px; font-weight: 500; width: 100%; }
        .form-input:focus { outline: none; border-color: #0F4C81; box-shadow: 0 0 0 2px rgba(15,76,129,0.1); }
        .btn-primary { background-color: #0F4C81; color: white; height: 36px; border-radius: 6px; font-size: 14px; font-weight: 500; padding: 0 24px; border: none; cursor: pointer; transition: background-color 0.2s; }
        .btn-primary:hover { background-color: #1E293B; }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="antialiased bg-white">
    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH D:\jay erp\resources\views/layouts/landing.blade.php ENDPATH**/ ?>