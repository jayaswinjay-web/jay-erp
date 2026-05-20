<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'JAY ERP'); ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Crect width='40' height='40' rx='8' fill='%230F4C81'/%3E%3Cpath d='M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z' fill='white'/%3E%3C/svg%3E">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <style>
        [x-cloak] { display: none !important; }
        .flash-message {
            animation: flashFadeIn 0.3s ease-out;
        }
        @keyframes flashFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="h-screen flex overflow-x-hidden"
      x-data="{ agentOpen: localStorage.getItem('annaAgentOpen') === 'true' }"
      x-init="$watch('agentOpen', val => { localStorage.setItem('annaAgentOpen', val); if (val) setTimeout(() => document.getElementById('annaAgentInput')?.focus(), 350) })"
      @anna-agent-toggle.window="agentOpen = !agentOpen"
      @anna-agent-open.window="agentOpen = true"
      @anna-agent-close.window="agentOpen = false">

    <div class="flex-1 min-w-0 min-h-0 flex">
        <!-- Sidebar -->
        <div class="w-80 shrink-0 z-30 bg-[#0F4C81] flex flex-col min-h-0">
        <div class="flex items-center justify-between h-14 px-5 border-b border-white/20 relative">
            <div class="flex items-center gap-3">
                <svg class="w-8 h-8" viewBox="0 0 40 40" fill="none">
                    <rect width="40" height="40" rx="8" fill="white"/>
                    <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="#0F4C81"/>
                </svg>
                <?php 
                $companyId = session('active_company_id');
                $company = null;
                if($companyId) {
                    $company = \App\Models\Company::find($companyId);
                } elseif(auth()->check()) {
                    $company = auth()->user()->companies->first();
                }
                ?>
                <span class="ml-3 text-sm font-semibold text-white"><?php echo e($company?->name ?? 'JAY ERP'); ?></span>
            </div>
            <div class="flex items-center gap-1" style="position: relative;">
                <button @click="agentOpen = !agentOpen"
                        class="p-1.5 rounded-lg hover:bg-white/10 transition-colors"
                        title="AI Agent"
                        :class="agentOpen ? 'bg-white/20' : ''">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </button>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('shared.notifications');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1045234026-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">
            <a href="/dashboard" class="nav-item <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
                <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view leads')): ?>
            <div x-data="{ open: <?php echo e(request()->is('sales/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('sales/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="flex-1 text-left">Sales</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view leads')): ?><a href="/sales/leads" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Leads</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view customers')): ?><a href="/sales/customers" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Customers</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view quotes')): ?><a href="/sales/quotes" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Quotes</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view sales orders')): ?><a href="/sales/sales-orders" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Sales Orders</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view invoices')): ?><a href="/sales/invoices" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Invoices</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view payments')): ?><a href="/sales/payments" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Payments</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view credit notes')): ?><a href="/sales/credit-notes" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Credit Notes</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view vendors')): ?>
            <div x-data="{ open: <?php echo e(request()->is('purchase/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('purchase/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                        <span class="flex-1 text-left">Purchase</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view vendors')): ?><a href="/purchase/vendors" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Vendors</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase orders')): ?><a href="/purchase/purchase-orders" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Purchase Orders</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bills')): ?><a href="/purchase/bills" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Bills</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view expenses')): ?><a href="/purchase/expenses" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Expenses</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view products')): ?>
            <div x-data="{ open: <?php echo e(request()->is('inventory/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('inventory/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span class="flex-1 text-left">Inventory</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view products')): ?><a href="/inventory/products" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Products</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product categories')): ?><a href="/inventory/product-categories" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Categories</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view stock')): ?><a href="/inventory/stocks" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Stock Levels</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view warehouses')): ?><a href="/inventory/warehouses" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Warehouses</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view batches')): ?><a href="/inventory/batches" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Batches / Lots</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view work centers')): ?>
            <div x-data="{ open: <?php echo e(request()->is('manufacturing/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('manufacturing/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.325-1.325 1.714-2.317 3.175-2.317s2.85.992 3.175 2.317c.325 1.325 1.714 2.317 3.175 2.317s2.85-.992 3.175-2.317c.325-1.325 1.714-2.317 3.175-2.317s2.85.992 3.175 2.317M12 12a4 4 0 100-8 4 4 0 000 8z"></path></svg>
                        <span class="flex-1 text-left">Manufacturing</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view work orders')): ?><a href="/manufacturing/work-orders" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Work Orders</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bill of materials')): ?><a href="/manufacturing/bill-of-materials" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Bill of Materials</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view work centers')): ?><a href="/manufacturing/work-centers" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Work Centers</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view quality checklists')): ?><a href="/manufacturing/quality-checklists" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Quality</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view chart of accounts')): ?>
            <div x-data="{ open: <?php echo e(request()->is('finance/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('finance/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM1 1v4h4M1 1v4h4M20 23v-4h-4M1 19v-4h4"></path></svg>
                        <span class="flex-1 text-left">Finance</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view chart of accounts')): ?><a href="/finance/chart-of-accounts" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Chart of Accounts</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view journal entries')): ?><a href="/finance/journal-entries" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Journal Entries</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank accounts')): ?><a href="/finance/bank-accounts" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Bank Accounts</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view budgets')): ?><a href="/finance/budgets" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Budgets</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view cost centers')): ?><a href="/finance/cost-centers" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Cost Centers</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank accounts')): ?><a href="/finance/bank-reconciliation" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Bank Reconciliation</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view financial reports')): ?><a href="/reports" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Reports</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view financial reports')): ?><a href="/finance/financial-reports" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Financial Reports</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view tax reports')): ?><a href="/finance/taxes" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Taxes</a><?php endif; ?>
                    <a href="/finance/payments" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Payments</a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view employees')): ?>
            <div x-data="{ open: <?php echo e(request()->is('hr/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('hr/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="flex-1 text-left">HR</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view employees')): ?><a href="/hr/employees" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Employees</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view departments')): ?><a href="/hr/departments" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Departments</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view attendance')): ?><a href="/hr/attendances" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Attendance</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view leave applications')): ?><a href="/hr/leave-applications" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Leave</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view payroll')): ?><a href="/hr/payroll-runs" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Payroll</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view loans')): ?><a href="/hr/loans" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Loans</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view expense claims')): ?><a href="/hr/expense-claims" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Expense Claims</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view job positions')): ?><a href="/hr/job-positions" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Recruitment</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view projects')): ?>
            <div x-data="{ open: <?php echo e(request()->is('projects/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('projects/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <span class="flex-1 text-left">Projects</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view projects')): ?><a href="/projects" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">All Projects</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view tasks')): ?><a href="/projects/tasks" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Tasks</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view milestones')): ?><a href="/projects/milestones" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Milestones</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view timesheets')): ?><a href="/projects/timesheets" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Timesheets</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view documents')): ?>
            <div x-data="{ open: <?php echo e(request()->is('documents/*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('documents/*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span class="flex-1 text-left">Documents</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <a href="/documents" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">All Documents</a>
                    <a href="/documents/folders" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Folders</a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['edit settings', 'view company users', 'view roles', 'view workflows', 'view integrations', 'view settings'])): ?>
            <div x-data="{ open: <?php echo e(request()->is('settings*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('settings*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.325-1.325 1.714-2.317 3.175-2.317 1.461 0 2.85 1.092 3.175 2.317M12 2v4m0 12v4M4.317 10.325c1.325-.325 2.317-1.714 2.317-3.175 0-1.461-1.092-2.85-2.317-3.175M2 12h4m12 0h4"></path></svg>
                        <span class="flex-1 text-left">Settings</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit settings')): ?><a href="/settings/company/edit" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Company</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view company users')): ?><a href="/settings/users" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Users</a><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('Super Admin')): ?><a href="/settings/roles" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Roles</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view workflows')): ?><a href="/settings/workflows" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Workflows</a><?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view integrations')): ?><a href="/settings/integration-configs" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Integrations</a><?php endif; ?>
                    <a href="/settings/payment-gateways" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Payment Gateways</a>
                    <a href="/anna-ai/dashboard" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Agent Dashboard</a>
                    <a href="/anna-ai/settings" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">AI Providers</a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view settings')): ?><a href="/settings" class="block py-1.5 text-xs text-slate-400 hover:text-white transition-colors">Preferences</a><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('Super Admin')): ?>
            <div x-data="{ open: <?php echo e(request()->is('settings/super-admin*') ? 'true' : 'false'); ?> }" class="nav-group">
                <button @click="open = !open" class="nav-item w-full <?php echo e(request()->is('settings/super-admin*') ? 'active' : ''); ?>">
                    <div class="flex items-center w-full">
                        <svg class="w-4 h-4 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="flex-1 text-left text-yellow-400">Super Admin</span>
                        <svg class="w-3 h-3 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>
                <div x-show="open" x-collapse class="mt-0.5 space-y-0.5 pl-11">
                    <a href="/settings/super-admin" class="block py-1.5 text-xs text-yellow-400 hover:text-white transition-colors font-medium">Dashboard</a>
                    <a href="/settings/super-admin/companies" class="block py-1.5 text-xs text-yellow-400 hover:text-white transition-colors">Companies</a>
                    <a href="/settings/super-admin/promo-codes" class="block py-1.5 text-xs text-yellow-400 hover:text-white transition-colors">Promo Codes</a>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <div class="border-t border-white/20 p-3">
            <a href="<?php echo e(route('logout')); ?>" class="nav-item w-full text-left text-red-300 hover:text-red-100" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </a>
            <form id="logout-form" method="POST" action="<?php echo e(route('logout')); ?>" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
        </div>
    </div>

    <main class="flex-1 bg-slate-50 p-6 min-w-0 min-h-0 overflow-y-auto">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2 flash-message">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-emerald-700"><?php echo e(session('success')); ?></p>
            <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2 flash-message">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-red-700"><?php echo e(session('error')); ?></p>
            <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    </div>

    <div x-cloak
         :style="agentOpen ? 'width: 320px; border-left-width: 1px; height: 100vh;' : 'width: 0px; border-left-width: 0px; height: 100vh;'"
         class="bg-white overflow-hidden shrink-0 transition-all duration-300 ease-in-out border-gray-200">
         <div class="w-80 h-full flex flex-col min-h-0">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('anna-ai.agent-panel');

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1045234026-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>

    <!-- Toggle Button -->
    <button
        x-data
        @click="agentOpen = !agentOpen"
        class="fixed bottom-6 z-40 w-11 h-11 rounded-xl bg-indigo-600 text-white shadow-lg hover:shadow-xl hover:bg-indigo-700 transition-all flex items-center justify-center"
        title="Toggle AI Agent"
        :style="agentOpen ? 'right: 344px' : 'right: 24px'"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\jay erp\resources\views\layouts\app.blade.php ENDPATH**/ ?>