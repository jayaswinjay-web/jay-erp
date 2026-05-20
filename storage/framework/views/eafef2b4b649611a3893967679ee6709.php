<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - JAY ERP</title>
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
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-jay-light min-h-screen flex items-center justify-center p-4 py-8">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 mb-4">
                <svg width="64" height="64" viewBox="0 0 40 40" fill="none">
                    <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                    <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-jay-slate">Create Enterprise Account</h1>
            <p class="mt-2 text-sm text-jay-gray">Get JAY ERP for your company</p>
        </div>

        <div class="bg-white border border-jay-border rounded-lg p-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded">
                    <ul class="text-red-600 text-sm space-y-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                <h3 class="text-lg font-semibold text-jay-slate mb-4">Promo Code</h3>
                <div class="mb-6">
                    <label for="promo_code" class="block text-sm font-medium text-jay-slate mb-2">Promo Code *</label>
                    <input id="promo_code" type="text" name="promo_code" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent uppercase" placeholder="XXXX-XXXX-XXXX" required value="<?php echo e(old('promo_code')); ?>">
                    <p class="mt-1 text-xs text-jay-gray">Get this code from your account manager</p>
                </div>

                <hr class="my-6 border-jay-border">
                <h3 class="text-lg font-semibold text-jay-slate mb-4">Company Info</h3>

                <div class="mb-4">
                    <label for="company_name" class="block text-sm font-medium text-jay-slate mb-2">Company Name *</label>
                    <input id="company_name" type="text" name="company_name" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" placeholder="Your Company" required value="<?php echo e(old('company_name')); ?>">
                </div>

                <div class="mb-4">
                    <label for="industry" class="block text-sm font-medium text-jay-slate mb-2">Industry</label>
                    <select id="industry" name="industry" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent bg-white">
                        <option value="">Select</option>
                        <option value="manufacturing">Manufacturing</option>
                        <option value="retail">Retail</option>
                        <option value="services">Services</option>
                        <option value="technology">Technology</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="company_size" class="block text-sm font-medium text-jay-slate mb-2">Company Size</label>
                    <select id="company_size" name="company_size" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent bg-white">
                        <option value="">Select</option>
                        <option value="1-10">1-10</option>
                        <option value="11-50">11-50</option>
                        <option value="51-200">51-200</option>
                        <option value="200+">200+</option>
                    </select>
                </div>

                <hr class="my-6 border-jay-border">
                <h3 class="text-lg font-semibold text-jay-slate mb-4">Your Account</h3>

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-jay-slate mb-2">Your Name *</label>
                    <input id="name" type="text" name="name" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" required value="<?php echo e(old('name')); ?>">
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-jay-slate mb-2">Email *</label>
                    <input id="email" type="email" name="email" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" required value="<?php echo e(old('email')); ?>">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-jay-slate mb-2">Password *</label>
                    <input id="password" type="password" name="password" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" required>
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-jay-slate mb-2">Confirm *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="w-full border border-jay-border rounded px-3 py-2 text-sm focus:outline-none focus:border-jay-accent" required>
                </div>

                <button type="submit" class="w-full bg-jay-accent hover:bg-jay-slate text-white font-medium py-2 px-4 rounded transition-colors">
                    Create Enterprise Account
                </button>
            </form>
        </div>
    </div>
</body>
</html><?php /**PATH D:\jay erp\resources\views/auth/register.blade.php ENDPATH**/ ?>