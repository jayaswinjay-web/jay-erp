<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Wizard - JAY ERP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        .form-input { border: 1px solid #E2E8F0; border-radius: 6px; height: 36px; padding: 0 12px; font-size: 14px; font-weight: 500; width: 100%; }
        .form-input:focus { outline: none; border-color: #0F4C81; box-shadow: 0 0 0 2px rgba(15,76,129,0.1); }
        .form-select { border: 1px solid #E2E8F0; border-radius: 6px; height: 36px; padding: 0 12px; font-size: 14px; font-weight: 500; width: 100%; background-color: white; }
        .btn-primary { background-color: #0F4C81; color: white; height: 36px; border-radius: 6px; font-size: 14px; font-weight: 500; padding: 0 24px; border: none; cursor: pointer; transition: background-color 0.2s; }
        .btn-primary:hover { background-color: #1E293B; }
        .btn-secondary { background-color: white; color: #1E293B; height: 36px; border-radius: 6px; font-size: 14px; font-weight: 500; padding: 0 24px; border: 1px solid #E2E8F0; cursor: pointer; transition: background-color 0.2s; }
        .btn-secondary:hover { background-color: #F8FAFC; }
        .checkbox { width: 16px; height: 16px; border: 1px solid #E2E8F0; border-radius: 4px; accent-color: #0F4C81; }
        .progress-bar { height: 4px; background-color: #E2E8F0; border-radius: 2px; overflow: hidden; }
        .progress-fill { height: 100%; background-color: #0F4C81; transition: width 0.3s; }
        .step-circle { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 500; }
    </style>
</head>
<body class="min-h-screen py-8">
    <div class="max-w-3xl mx-auto px-4">
        <div class="flex justify-center mb-8">
            <svg width="48" height="48" viewBox="0 0 40 40" fill="none">
                <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
            </svg>
        </div>
        <h1 class="text-2xl font-semibold text-center text-[#1E293B] mb-2">Setup Your JAY ERP</h1>
        <p class="text-sm text-center text-gray-500 mb-8">Complete the following steps to get your account ready</p>

        <!-- Progress Bar -->
        <div class="mb-8" x-data="{ step: 1 }">
            <div class="progress-bar mb-4">
                <div class="progress-fill" :style="`width: ${(step-1)/4*100}%`"></div>
            </div>
            <div class="flex justify-between">
                <div class="flex flex-col items-center">
                    <div class="step-circle" :class="step >= 1 ? 'bg-[#0F4C81] text-white' : 'bg-gray-200 text-gray-500'">1</div>
                    <span class="text-xs mt-1 text-gray-500">Company</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="step-circle" :class="step >= 2 ? 'bg-[#0F4C81] text-white' : 'bg-gray-200 text-gray-500'">2</div>
                    <span class="text-xs mt-1 text-gray-500">Fiscal</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="step-circle" :class="step >= 3 ? 'bg-[#0F4C81] text-white' : 'bg-gray-200 text-gray-500'">3</div>
                    <span class="text-xs mt-1 text-gray-500">Modules</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="step-circle" :class="step >= 4 ? 'bg-[#0F4C81] text-white' : 'bg-gray-200 text-gray-500'">4</div>
                    <span class="text-xs mt-1 text-gray-500">Team</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="step-circle" :class="step >= 5 ? 'bg-[#0F4C81] text-white' : 'bg-gray-200 text-gray-500'">5</div>
                    <span class="text-xs mt-1 text-gray-500">Done</span>
                </div>
            </div>

            <div class="bg-white rounded border border-[#E2E8F0] p-8 mt-8">
                <form method="POST" action="<?php echo e(route('setup.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Step 1: Company Profile -->
                    <div x-show="step === 1">
                        <h2 class="text-lg font-semibold text-[#1E293B] mb-6">Company Profile</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Company Name</label>
                                <input type="text" name="company_name" class="form-input" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Tax ID</label>
                                <input type="text" name="tax_id" class="form-input">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-[#1E293B] mb-1">Address</label>
                            <input type="text" name="address" class="form-input" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Phone</label>
                                <input type="tel" name="phone" class="form-input" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Email</label>
                                <input type="email" name="email" class="form-input" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-[#1E293B] mb-1">Website</label>
                            <input type="url" name="website" class="form-input">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-[#1E293B] mb-1">Company Logo</label>
                            <input type="file" name="logo" accept="image/*" class="form-input pt-1.5">
                        </div>
                        <div class="flex justify-end">
                            <button type="button" @click="step = 2" class="btn-primary">Next</button>
                        </div>
                    </div>

                    <!-- Step 2: Fiscal Year -->
                    <div x-show="step === 2">
                        <h2 class="text-lg font-semibold text-[#1E293B] mb-6">Fiscal Year Settings</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Fiscal Year Start Month</label>
                                <select name="fiscal_month" class="form-select" required>
                                    <option value="1">January</option>
                                    <option value="4">April</option>
                                    <option value="7">July</option>
                                    <option value="10">October</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Currency</label>
                                <select name="currency" class="form-select" required>
                                    <option value="USD">USD - US Dollar</option>
                                    <option value="EUR">EUR - Euro</option>
                                    <option value="GBP">GBP - British Pound</option>
                                    <option value="INR">INR - Indian Rupee</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Timezone</label>
                                <select name="timezone" class="form-select" required>
                                    <option value="UTC">UTC</option>
                                    <option value="America/New_York">Eastern Time</option>
                                    <option value="America/Chicago">Central Time</option>
                                    <option value="America/Denver">Mountain Time</option>
                                    <option value="America/Los_Angeles">Pacific Time</option>
                                    <option value="Europe/London">London</option>
                                    <option value="Asia/Kolkata">Mumbai</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#1E293B] mb-1">Date Format</label>
                                <select name="date_format" class="form-select" required>
                                    <option value="Y-m-d">YYYY-MM-DD</option>
                                    <option value="m/d/Y">MM/DD/YYYY</option>
                                    <option value="d/m/Y">DD/MM/YYYY</option>
                                    <option value="d.m.Y">DD.MM.YYYY</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <button type="button" @click="step = 1" class="btn-secondary">Back</button>
                            <button type="button" @click="step = 3" class="btn-primary">Next</button>
                        </div>
                    </div>

                    <!-- Step 3: Modules Toggle -->
                    <div x-show="step === 3">
                        <h2 class="text-lg font-semibold text-[#1E293B] mb-6">Select Modules</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="sales" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Sales & CRM</div>
                                    <div class="text-xs text-gray-500">Leads, deals, invoicing</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="purchase" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Purchase</div>
                                    <div class="text-xs text-gray-500">Procurement, vendors</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="inventory" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Inventory</div>
                                    <div class="text-xs text-gray-500">Stock, warehouses</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="accounting" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Accounting</div>
                                    <div class="text-xs text-gray-500">General ledger, reports</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="hr" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">HR & Payroll</div>
                                    <div class="text-xs text-gray-500">Employees, payroll</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="projects" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Projects</div>
                                    <div class="text-xs text-gray-500">Tasks, timelines</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="manufacturing" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Manufacturing</div>
                                    <div class="text-xs text-gray-500">BOM, production</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-[#E2E8F0] rounded hover:border-[#0F4C81] cursor-pointer">
                                <input type="checkbox" name="modules[]" value="documents" class="checkbox">
                                <div>
                                    <div class="text-sm font-medium text-[#1E293B]">Documents</div>
                                    <div class="text-xs text-gray-500">File management</div>
                                </div>
                            </label>
                        </div>
                        <div class="flex justify-between">
                            <button type="button" @click="step = 2" class="btn-secondary">Back</button>
                            <button type="button" @click="step = 4" class="btn-primary">Next</button>
                        </div>
                    </div>

                    <!-- Step 4: Invite Team -->
                    <div x-show="step === 4" x-data="{ team: [{email: '', role: 'user'}] }">
                        <h2 class="text-lg font-semibold text-[#1E293B] mb-6">Invite Team Members</h2>
                        <template x-for="(member, index) in team" :key="index">
                            <div class="grid grid-cols-12 gap-4 mb-4">
                                <div class="col-span-6">
                                    <input type="email" x-model="member.email" :name="`team[${index}][email]`" placeholder="Email address" class="form-input">
                                </div>
                                <div class="col-span-4">
                                    <select x-model="member.role" :name="`team[${index}][role]`" class="form-select">
                                        <option value="admin">Admin</option>
                                        <option value="manager">Manager</option>
                                        <option value="user">User</option>
                                        <option value="viewer">Viewer</option>
                                    </select>
                                </div>
                                <div class="col-span-2 flex items-center">
                                    <button type="button" @click="team.splice(index, 1)" class="text-red-500 hover:text-red-700" x-show="team.length > 1">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="team.push({email: '', role: 'user'})" class="text-sm text-[#0F4C81] hover:underline mb-6">+ Add another member</button>
                        <div class="flex justify-between">
                            <button type="button" @click="step = 3" class="btn-secondary">Back</button>
                            <button type="button" @click="step = 5" class="btn-primary">Next</button>
                        </div>
                    </div>

                    <!-- Step 5: Complete -->
                    <div x-show="step === 5">
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-semibold text-[#1E293B] mb-2">Setup Complete!</h2>
                            <p class="text-sm text-gray-500 mb-8">Your JAY ERP is ready. You can now start managing your business.</p>
                            <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary inline-block text-center no-underline">Go to Dashboard</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH D:\jay erp\resources\views\auth\setup-wizard.blade.php ENDPATH**/ ?>