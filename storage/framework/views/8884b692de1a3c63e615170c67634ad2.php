<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - JAY ERP</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Crect width='40' height='40' rx='8' fill='%230F4C81'/%3E%3Cpath d='M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z' fill='white'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-jay-light min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 mb-4">
                <svg width="64" height="64" viewBox="0 0 40 40" fill="none">
                    <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                    <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-jay-slate">Sign in to JAY ERP</h1>
            <p class="mt-2 text-sm text-jay-gray">Enter your credentials to access your account</p>
        </div>

        <div class="bg-white border border-jay-border rounded-lg p-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded">
                    <p class="text-red-600 text-sm"><?php echo e(session('error')); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded">
                    <ul class="text-red-600 text-sm space-y-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-jay-slate mb-2">Email address</label>
                    <input id="email" type="email" name="email" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" placeholder="you@company.com" required autofocus value="<?php echo e(old('email')); ?>">
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-jay-slate mb-2">Password</label>
                    <input id="password" type="password" name="password" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" placeholder="Enter your password" required>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-jay-border text-jay-accent focus:ring-jay-accent">
                        <span class="text-sm text-jay-gray">Remember me</span>
                    </label>
                    <a href="<?php echo e(route('password.request')); ?>" class="text-sm font-medium text-jay-accent hover:underline">Forgot password?</a>
                </div>

                <button type="submit" class="w-full bg-jay-accent hover:bg-jay-slate text-white font-medium py-2 px-4 rounded transition-colors">
                    Sign In
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-jay-border text-center">
                <p class="text-sm text-jay-gray">
                    Don't have an account?
                    <a href="<?php echo e(route('register')); ?>" class="font-medium text-jay-accent hover:underline">Get Started</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH D:\jay erp\resources\views/auth/login.blade.php ENDPATH**/ ?>