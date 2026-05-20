<?php $__env->startSection('content'); ?>
<!-- Sticky Navbar -->
<nav class="sticky top-0 z-50 bg-white transition-shadow duration-300" x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 10" :class="{ 'shadow-md': scrolled }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                    <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
                </svg>
                <span class="ml-2 text-lg font-semibold text-jay-slate">JAY ERP</span>
            </div>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="text-sm font-medium text-jay-gray hover:text-jay-slate">Features</a>
                <a href="#modules" class="text-sm font-medium text-jay-gray hover:text-jay-slate">Modules</a>
                <a href="#pricing" class="text-sm font-medium text-jay-gray hover:text-jay-slate">Pricing</a>
                <a href="#about" class="text-sm font-medium text-jay-gray hover:text-jay-slate">About</a>
                <a href="#contact" class="text-sm font-medium text-jay-gray hover:text-jay-slate">Contact</a>
            </div>

            <!-- Desktop CTA -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-jay-slate hover:text-jay-accent px-4 py-2">Sign In</a>
                <a href="<?php echo e(route('register')); ?>" class="text-sm font-medium text-white bg-jay-accent hover:bg-jay-slate px-4 py-2 rounded-md">Get Started Free</a>
            </div>

            <!-- Mobile Hamburger -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-jay-slate hover:text-jay-accent">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" class="md:hidden pb-4 space-y-2">
            <a href="#features" class="block px-3 py-2 text-sm font-medium text-jay-gray hover:text-jay-slate">Features</a>
            <a href="#modules" class="block px-3 py-2 text-sm font-medium text-jay-gray hover:text-jay-slate">Modules</a>
            <a href="#pricing" class="block px-3 py-2 text-sm font-medium text-jay-gray hover:text-jay-slate">Pricing</a>
            <a href="#about" class="block px-3 py-2 text-sm font-medium text-jay-gray hover:text-jay-slate">About</a>
            <a href="#contact" class="block px-3 py-2 text-sm font-medium text-jay-gray hover:text-jay-slate">Contact</a>
            <div class="border-t border-jay-border pt-2">
                <a href="<?php echo e(route('login')); ?>" class="block px-3 py-2 text-sm font-medium text-jay-slate">Sign In</a>
                <a href="<?php echo e(route('register')); ?>" class="block px-3 py-2 text-sm font-medium text-white bg-jay-accent rounded-md text-center mt-2">Get Started Free</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column (55%) -->
            <div class="lg:col-span-7">
                <h1 class="text-4xl md:text-5xl font-bold text-jay-slate leading-tight">One platform to run your entire business.</h1>
                <p class="mt-6 text-lg text-jay-gray max-w-lg">From sales to payroll, inventory to projects - manage your entire operation in one unified system built for growing businesses.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="<?php echo e(route('register')); ?>" class="px-6 py-3 bg-jay-accent text-white font-medium rounded-md hover:bg-jay-slate transition">Start Free Trial</a>
                    <a href="#demo" class="px-6 py-3 border border-jay-border text-jay-slate font-medium rounded-md hover:border-jay-accent hover:text-jay-accent transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Watch Demo
                    </a>
                </div>
                <!-- Client Logos Strip -->
                <div class="mt-16 pt-8 border-t border-jay-border">
                    <p class="text-sm text-jay-gray mb-4">Trusted by businesses in 12+ industries</p>
                    <div class="flex flex-wrap gap-8 items-center opacity-70">
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <rect x="10" y="5" width="20" height="20" rx="4"/>
                            <rect x="35" y="8" width="50" height="4" rx="2"/>
                            <rect x="35" y="16" width="40" height="4" rx="2"/>
                        </svg>
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <circle cx="20" cy="15" r="10"/>
                            <rect x="35" y="10" width="60" height="4" rx="2"/>
                            <rect x="35" y="18" width="45" height="4" rx="2"/>
                        </svg>
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <polygon points="20,5 35,25 5,25"/>
                            <rect x="40" y="8" width="50" height="4" rx="2"/>
                            <rect x="40" y="16" width="40" height="4" rx="2"/>
                        </svg>
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <rect x="10" y="5" width="20" height="20" rx="10"/>
                            <rect x="35" y="10" width="60" height="4" rx="2"/>
                            <rect x="35" y="18" width="50" height="4" rx="2"/>
                        </svg>
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <path d="M10 25 L20 5 L30 25"/>
                            <rect x="35" y="8" width="50" height="4" rx="2"/>
                            <rect x="35" y="16" width="45" height="4" rx="2"/>
                        </svg>
                        <svg width="120" height="30" viewBox="0 0 120 30" fill="#1E293B">
                            <rect x="10" y="10" width="20" height="10" rx="5"/>
                            <rect x="35" y="8" width="60" height="4" rx="2"/>
                            <rect x="35" y="16" width="40" height="4" rx="2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Right Column (45%): ERP Dashboard Mockup -->
            <div class="lg:col-span-5">
                <div class="bg-jay-light border border-jay-border rounded-lg shadow-sm overflow-hidden">
                    <div class="flex h-96">
                        <div class="w-16 bg-jay-slate p-2 flex flex-col items-center gap-4">
                            <div class="w-8 h-8 rounded bg-jay-accent"></div>
                            <div class="w-6 h-6 rounded bg-white/20"></div>
                            <div class="w-6 h-6 rounded bg-white/20"></div>
                            <div class="w-6 h-6 rounded bg-white/20"></div>
                            <div class="w-6 h-6 rounded bg-white/20"></div>
                        </div>
                        <div class="flex-1 p-4 space-y-4">
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-white p-3 rounded border border-jay-border">
                                    <div class="text-xs text-jay-gray">Revenue</div>
                                    <div class="text-lg font-semibold">$24.5k</div>
                                </div>
                                <div class="bg-white p-3 rounded border border-jay-border">
                                    <div class="text-xs text-jay-gray">Orders</div>
                                    <div class="text-lg font-semibold">142</div>
                                </div>
                                <div class="bg-white p-3 rounded border border-jay-border">
                                    <div class="text-xs text-jay-gray">Users</div>
                                    <div class="text-lg font-semibold">89</div>
                                </div>
                            </div>
                            <div class="bg-white p-3 rounded border border-jay-border h-24 flex items-end gap-1">
                                <div class="w-4 bg-jay-accent/30 rounded-t h-10"></div>
                                <div class="w-4 bg-jay-accent/40 rounded-t h-14"></div>
                                <div class="w-4 bg-jay-accent/50 rounded-t h-12"></div>
                                <div class="w-4 bg-jay-accent/60 rounded-t h-16"></div>
                                <div class="w-4 bg-jay-accent/70 rounded-t h-20"></div>
                                <div class="w-4 bg-jay-accent/80 rounded-t h-18"></div>
                                <div class="w-4 bg-jay-accent/90 rounded-t h-24"></div>
                            </div>
                            <div class="bg-white rounded border border-jay-border">
                                <div class="px-3 py-2 border-b border-jay-border text-xs font-medium text-jay-gray">Recent Orders</div>
                                <div class="px-3 py-2 border-b border-jay-border flex justify-between text-xs">
                                    <span>#1001</span>
                                    <span>$1,240</span>
                                </div>
                                <div class="px-3 py-2 border-b border-jay-border flex justify-between text-xs">
                                    <span>#1002</span>
                                    <span>$890</span>
                                </div>
                                <div class="px-3 py-2 flex justify-between text-xs">
                                    <span>#1003</span>
                                    <span>$2,100</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KPI Stats Strip -->
<section class="bg-jay-accent py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-white">50+</div>
                <div class="mt-1 text-sm text-white/80">Modules</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white">10,000+</div>
                <div class="mt-1 text-sm text-white/80">Businesses</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white">99.9%</div>
                <div class="mt-1 text-sm text-white/80">Uptime</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-white">24/7</div>
                <div class="mt-1 text-sm text-white/80">Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Core Features Grid -->
<section id="features" class="py-20 bg-jay-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Everything your business needs</h2>
            <p class="mt-4 text-lg text-jay-gray">Comprehensive modules designed to work together seamlessly</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature Card 1 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Sales & CRM</h3>
                <p class="mt-2 text-sm text-jay-gray">Manage leads, track deals, and automate sales workflows to close more deals faster.</p>
            </div>
            <!-- Feature Card 2 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Purchase Management</h3>
                <p class="mt-2 text-sm text-jay-gray">Streamline procurement, manage vendors, and automate purchase orders from requisition to payment.</p>
            </div>
            <!-- Feature Card 3 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Inventory Control</h3>
                <p class="mt-2 text-sm text-jay-gray">Track stock levels, manage warehouses, and automate reordering to prevent stockouts.</p>
            </div>
            <!-- Feature Card 4 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Financial Accounting</h3>
                <p class="mt-2 text-sm text-jay-gray">General ledger, accounts payable/receivable, and financial reporting compliant with global standards.</p>
            </div>
            <!-- Feature Card 5 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">HR & Payroll</h3>
                <p class="mt-2 text-sm text-jay-gray">Manage employee records, process payroll, and track attendance with integrated leave management.</p>
            </div>
            <!-- Feature Card 6 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Project Management</h3>
                <p class="mt-2 text-sm text-jay-gray">Plan projects, track tasks, allocate resources, and monitor progress with Gantt charts and Kanban boards.</p>
            </div>
            <!-- Feature Card 7 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Manufacturing</h3>
                <p class="mt-2 text-sm text-jay-gray">Manage bill of materials, production planning, and quality control for efficient manufacturing operations.</p>
            </div>
            <!-- Feature Card 8 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Document Management</h3>
                <p class="mt-2 text-sm text-jay-gray">Store, organize, and share business documents with version control and role-based access.</p>
            </div>
            <!-- Feature Card 9 -->
            <div class="bg-white p-6 rounded border border-jay-border hover:border-jay-accent transition">
                <svg class="w-6 h-6 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-jay-slate">Analytics & Reports</h3>
                <p class="mt-2 text-sm text-jay-gray">Generate custom reports, visualize data with interactive dashboards, and gain actionable business insights.</p>
            </div>
        </div>
    </div>
</section>

<!-- Module Deep-Dive (Tabbed) -->
<section id="modules" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Powerful modules for every department</h2>
            <p class="mt-4 text-lg text-jay-gray">Explore our most popular modules designed to streamline your operations</p>
        </div>
        <div x-data="{ activeTab: 'finance' }">
            <!-- Tab Bar -->
            <div class="flex border-b border-jay-border mb-8 overflow-x-auto">
                <button @click="activeTab = 'finance'" :class="activeTab === 'finance' ? 'border-jay-accent text-jay-accent' : 'border-transparent text-jay-gray hover:text-jay-slate'" class="px-4 py-2 font-medium text-sm border-b-2 transition whitespace-nowrap">Finance</button>
                <button @click="activeTab = 'sales'" :class="activeTab === 'sales' ? 'border-jay-accent text-jay-accent' : 'border-transparent text-jay-gray hover:text-jay-slate'" class="px-4 py-2 font-medium text-sm border-b-2 transition whitespace-nowrap">Sales</button>
                <button @click="activeTab = 'hr'" :class="activeTab === 'hr' ? 'border-jay-accent text-jay-accent' : 'border-transparent text-jay-gray hover:text-jay-slate'" class="px-4 py-2 font-medium text-sm border-b-2 transition whitespace-nowrap">HR</button>
                <button @click="activeTab = 'inventory'" :class="activeTab === 'inventory' ? 'border-jay-accent text-jay-accent' : 'border-transparent text-jay-gray hover:text-jay-slate'" class="px-4 py-2 font-medium text-sm border-b-2 transition whitespace-nowrap">Inventory</button>
                <button @click="activeTab = 'projects'" :class="activeTab === 'projects' ? 'border-jay-accent text-jay-accent' : 'border-transparent text-jay-gray hover:text-jay-slate'" class="px-4 py-2 font-medium text-sm border-b-2 transition whitespace-nowrap">Projects</button>
            </div>

            <!-- Tab Content -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left: Feature List -->
                <div class="md:col-span-5">
                    <div x-show="activeTab === 'finance'">
                        <h3 class="text-xl font-semibold text-jay-slate mb-4">Finance Module</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> General Ledger & Chart of Accounts</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Accounts Payable/Receivable</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Bank Reconciliation</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Tax Management & Compliance</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Financial Reporting (P&L, Balance Sheet)</li>
                        </ul>
                    </div>
                    <div x-show="activeTab === 'sales'">
                        <h3 class="text-xl font-semibold text-jay-slate mb-4">Sales Module</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Lead & Opportunity Management</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Quote & Invoice Generation</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Sales Order Processing</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Commission Tracking</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Sales Forecasting</li>
                        </ul>
                    </div>
                    <div x-show="activeTab === 'hr'">
                        <h3 class="text-xl font-semibold text-jay-slate mb-4">HR Module</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Employee Record Management</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Payroll Processing</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Leave & Attendance Tracking</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Performance Reviews</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Recruitment Management</li>
                        </ul>
                    </div>
                    <div x-show="activeTab === 'inventory'">
                        <h3 class="text-xl font-semibold text-jay-slate mb-4">Inventory Module</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Stock Level Tracking</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Warehouse Management</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Automated Reordering</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Batch & Expiry Tracking</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Stock Audits & Adjustments</li>
                        </ul>
                    </div>
                    <div x-show="activeTab === 'projects'">
                        <h3 class="text-xl font-semibold text-jay-slate mb-4">Projects Module</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Project Planning & Scheduling</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Task Management (Kanban/Gantt)</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Resource Allocation</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Time Tracking & Billing</li>
                            <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Budget & Cost Tracking</li>
                        </ul>
                    </div>
                </div>

                <!-- Right: Module Mockup -->
                <div class="md:col-span-7 bg-jay-light border border-jay-border rounded p-6">
                    <div class="bg-white rounded border border-jay-border p-4">
                        <div class="text-sm font-medium text-jay-slate mb-3">Finance Dashboard</div>
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-jay-light p-3 rounded">
                                <div class="text-xs text-jay-gray">Total Revenue</div>
                                <div class="text-lg font-semibold">$184,200</div>
                            </div>
                            <div class="bg-jay-light p-3 rounded">
                                <div class="text-xs text-jay-gray">Expenses</div>
                                <div class="text-lg font-semibold">$92,100</div>
                            </div>
                        </div>
                        <div class="h-32 bg-jay-light rounded flex items-end gap-1 p-2">
                            <div class="w-full bg-jay-accent/30 rounded-t h-16"></div>
                            <div class="w-full bg-jay-accent/40 rounded-t h-20"></div>
                            <div class="w-full bg-jay-accent/50 rounded-t h-24"></div>
                            <div class="w-full bg-jay-accent/60 rounded-t h-28"></div>
                            <div class="w-full bg-jay-accent/70 rounded-t h-32"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-jay-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Get started in minutes</h2>
            <p class="mt-4 text-lg text-jay-gray">Simple setup process to get your business running on JAY ERP</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <!-- Step 1 -->
            <div class="text-center relative">
                <div class="text-5xl font-bold text-jay-accent/20 mb-4">01</div>
                <h3 class="text-xl font-semibold text-jay-slate mb-2">Set Up Your Company</h3>
                <p class="text-sm text-jay-gray">Configure your company profile, fiscal year, and preferred settings in our guided setup wizard.</p>
                <div class="hidden md:block absolute top-10 left-2/3 w-1/3 h-0.5 bg-jay-border"></div>
            </div>
            <!-- Step 2 -->
            <div class="text-center relative">
                <div class="text-5xl font-bold text-jay-accent/20 mb-4">02</div>
                <h3 class="text-xl font-semibold text-jay-slate mb-2">Add Team & Modules</h3>
                <p class="text-sm text-jay-gray">Invite your team members and enable the modules you need for your specific business operations.</p>
                <div class="hidden md:block absolute top-10 left-2/3 w-1/3 h-0.5 bg-jay-border"></div>
            </div>
            <!-- Step 3 -->
            <div class="text-center">
                <div class="text-5xl font-bold text-jay-accent/20 mb-4">03</div>
                <h3 class="text-xl font-semibold text-jay-slate mb-2">Run Your Business</h3>
                <p class="text-sm text-jay-gray">Start managing your operations, tracking performance, and growing your business with real-time insights.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Simple, transparent pricing</h2>
            <p class="mt-4 text-lg text-jay-gray">Choose the plan that fits your business size and needs</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Starter Plan -->
            <div class="bg-jay-light border border-jay-border rounded p-6">
                <h3 class="text-xl font-semibold text-jay-slate">Starter</h3>
                <div class="mt-4 flex items-baseline">
                    <span class="text-4xl font-bold text-jay-slate">$29</span>
                    <span class="ml-1 text-jay-gray">/mo</span>
                </div>
                <p class="mt-2 text-sm text-jay-gray">For small businesses getting started</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 5 Users</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 10 Modules</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 5GB Storage</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Email Support</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="mt-8 block text-center px-6 py-3 border border-jay-accent text-jay-accent font-medium rounded-md hover:bg-jay-accent hover:text-white transition">Start Free Trial</a>
            </div>
            <!-- Professional Plan (Most Popular) -->
            <div class="bg-white border-t-4 border-jay-accent rounded shadow-md p-6 relative">
                <div class="absolute top-0 right-6 bg-jay-accent text-white text-xs font-medium px-3 py-1 rounded-b">Most Popular</div>
                <h3 class="text-xl font-semibold text-jay-slate">Professional</h3>
                <div class="mt-4 flex items-baseline">
                    <span class="text-4xl font-bold text-jay-slate">$79</span>
                    <span class="ml-1 text-jay-gray">/mo</span>
                </div>
                <p class="mt-2 text-sm text-jay-gray">For growing businesses with more needs</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 20 Users</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 30 Modules</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 50GB Storage</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Priority Support</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Custom Reports</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="mt-8 block text-center px-6 py-3 bg-jay-accent text-white font-medium rounded-md hover:bg-jay-slate transition">Start Free Trial</a>
            </div>
            <!-- Enterprise Plan -->
            <div class="bg-jay-light border border-jay-border rounded p-6">
                <h3 class="text-xl font-semibold text-jay-slate">Enterprise</h3>
                <div class="mt-4 flex items-baseline">
                    <span class="text-4xl font-bold text-jay-slate">$149</span>
                    <span class="ml-1 text-jay-gray">/mo</span>
                </div>
                <p class="mt-2 text-sm text-jay-gray">For large organizations with complex needs</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Unlimited Users</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> All Modules</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 500GB Storage</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 24/7 Phone Support</li>
                    <li class="flex items-start gap-2 text-sm text-jay-gray"><svg class="w-5 h-5 text-jay-accent mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Custom Integrations</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="mt-8 block text-center px-6 py-3 border border-jay-accent text-jay-accent font-medium rounded-md hover:bg-jay-accent hover:text-white transition">Start Free Trial</a>
            </div>
        </div>
        <p class="mt-8 text-center text-sm text-jay-gray">All plans include a 14-day free trial. No credit card required.</p>
    </div>
</section>

<!-- Watch Demo Section -->
<section id="demo" class="py-20 bg-jay-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">See JAY ERP in action</h2>
            <p class="mt-4 text-lg text-jay-gray">Watch how JAY ERP can transform your business operations</p>
        </div>
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="aspect-video bg-jay-slate flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-20 h-20 text-white/50 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="mt-4 text-white/70">Product Demo Video</p>
                        <p class="text-sm text-white/50">Duration: 3:24</p>
                    </div>
                </div>
            </div>
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="bg-white p-4 rounded border border-jay-border">
                    <div class="text-2xl font-bold text-jay-accent">3 min</div>
                    <div class="text-sm text-jay-gray">Quick Overview</div>
                </div>
                <div class="bg-white p-4 rounded border border-jay-border">
                    <div class="text-2xl font-bold text-jay-accent">10 min</div>
                    <div class="text-sm text-jay-gray">Full Feature Tour</div>
                </div>
                <div class="bg-white p-4 rounded border border-jay-border">
                    <div class="text-2xl font-bold text-jay-accent">15 min</div>
                    <div class="text-sm text-jay-gray">Module Deep-Dive</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-jay-slate">About JAY ERP</h2>
                <p class="mt-4 text-lg text-jay-gray">We're on a mission to make enterprise-grade business management accessible to businesses of all sizes.</p>
                <div class="mt-8 space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-jay-slate">Our Story</h3>
                        <p class="mt-2 text-sm text-jay-gray">Founded in 2020, JAY ERP was built with a simple vision: to streamline business operations through intuitive, powerful software that grows with your business.</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-jay-slate">Our Mission</h3>
                        <p class="mt-2 text-sm text-jay-gray">To empower businesses with the tools they need to succeed - from startups to enterprises, we provide the infrastructure for growth.</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-jay-slate">Why Choose Us</h3>
                        <ul class="mt-2 space-y-2 text-sm text-jay-gray">
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 50+ built-in modules</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> SOC 2 compliant security</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 99.9% uptime guarantee</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-jay-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 24/7 expert support</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="bg-jay-light rounded-lg p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-jay-accent">2020</div>
                        <div class="text-sm text-jay-gray mt-1">Founded</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-jay-accent">10K+</div>
                        <div class="text-sm text-jay-gray mt-1">Customers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-jay-accent">50+</div>
                        <div class="text-sm text-jay-gray mt-1">Modules</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-jay-accent">99.9%</div>
                        <div class="text-sm text-jay-gray mt-1">Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-jay-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Get in touch</h2>
            <p class="mt-4 text-lg text-jay-gray">Have questions? We'd love to hear from you</p>
        </div>
        <div class="max-w-2xl mx-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <form method="POST" action="<?php echo e(route('contact.store')); ?>" class="bg-white rounded-lg border border-jay-border p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-jay-slate mb-1">First Name</label>
                        <input type="text" name="first_name" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="John" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-jay-slate mb-1">Last Name</label>
                        <input type="text" name="last_name" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="Doe" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-jay-slate mb-1">Email</label>
                    <input type="email" name="email" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="john@company.com" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-jay-slate mb-1">Company</label>
                    <input type="text" name="company" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="Your Company">
                </div>
                <div>
                    <label class="block text-sm font-medium text-jay-slate mb-1">Phone</label>
                    <input type="tel" name="phone" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="+1 (555) 123-4567">
                </div>
                <div>
                    <label class="block text-sm font-medium text-jay-slate mb-1">Message</label>
                    <textarea name="message" rows="4" class="w-full px-3 py-2 border border-jay-border rounded focus:outline-none focus:ring-2 focus:ring-jay-accent focus:border-transparent" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="w-full px-6 py-3 bg-jay-accent text-white font-medium rounded-md hover:bg-jay-slate transition">Send Message</button>
            </form>
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div>
                    <svg class="w-8 h-8 text-jay-accent mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <div class="mt-2 text-sm font-medium text-jay-slate">Email</div>
                    <div class="text-xs text-jay-gray">support@jayerp.com</div>
                </div>
                <div>
                    <svg class="w-8 h-8 text-jay-accent mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <div class="mt-2 text-sm font-medium text-jay-slate">Phone</div>
                    <div class="text-xs text-jay-gray">+1 (800) 123-4567</div>
                </div>
                <div>
                    <svg class="w-8 h-8 text-jay-accent mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div class="mt-2 text-sm font-medium text-jay-slate">Office</div>
                    <div class="text-xs text-jay-gray">San Francisco, CA</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-20 bg-jay-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Loved by businesses worldwide</h2>
            <p class="mt-4 text-lg text-jay-gray">Hear what our customers have to say about JAY ERP</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white p-6 rounded border border-jay-border">
                <div class="pl-4 border-l-2 border-jay-accent">
                    <p class="text-sm text-jay-gray italic">"JAY ERP transformed our operations. We went from using 5 different tools to one unified system. Our efficiency increased by 40% in the first 3 months."</p>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-jay-accent text-white flex items-center justify-center font-medium text-sm">JD</div>
                    <div>
                        <div class="text-sm font-semibold text-jay-slate">John Doe</div>
                        <div class="text-xs text-jay-gray">CEO, TechSolutions Inc.</div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 2 -->
            <div class="bg-white p-6 rounded border border-jay-border">
                <div class="pl-4 border-l-2 border-jay-accent">
                    <p class="text-sm text-jay-gray italic">"The financial reporting alone saved us 20 hours per month. The implementation was smooth and the support team was incredibly helpful throughout the process."</p>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-jay-accent text-white flex items-center justify-center font-medium text-sm">SA</div>
                    <div>
                        <div class="text-sm font-semibold text-jay-slate">Sarah Adams</div>
                        <div class="text-xs text-jay-gray">CFO, RetailGrow</div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 3 -->
            <div class="bg-white p-6 rounded border border-jay-border">
                <div class="pl-4 border-l-2 border-jay-accent">
                    <p class="text-sm text-jay-gray italic">"We tried 3 other ERPs before JAY. This is the first one that actually fits our manufacturing workflow. The inventory module is a game-changer for us."</p>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-jay-accent text-white flex items-center justify-center font-medium text-sm">MR</div>
                    <div>
                        <div class="text-sm font-semibold text-jay-slate">Mike Rodriguez</div>
                        <div class="text-xs text-jay-gray">Operations Director, ManufactureCo</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-jay-slate">Frequently asked questions</h2>
            <p class="mt-4 text-lg text-jay-gray">Find answers to common questions about JAY ERP</p>
        </div>
        <div class="max-w-3xl mx-auto space-y-4" x-data="{ activeFaq: null }">
            <!-- FAQ 1 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 1 ? null : 1" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">How secure is my business data?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 1" class="p-4 pt-0 text-sm text-jay-gray">
                    We use AES-256 encryption for data at rest and TLS 1.3 for data in transit. Our servers are SOC 2 compliant and we perform regular security audits to ensure your data is always protected.
                </div>
            </div>
            <!-- FAQ 2 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 2 ? null : 2" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Can I manage multiple companies with one account?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 2" class="p-4 pt-0 text-sm text-jay-gray">
                    Yes, our Enterprise plan supports multiple company management from a single dashboard. You can manage separate financials, inventories, and teams for each company while maintaining consolidated reporting.
                </div>
            </div>
            <!-- FAQ 3 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 3 ? null : 3" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Is there a mobile app available?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 3" class="p-4 pt-0 text-sm text-jay-gray">
                    Yes, JAY ERP has native iOS and Android apps that give you full access to all modules on the go. You can approve invoices, check inventory levels, and manage tasks from anywhere.
                </div>
            </div>
            <!-- FAQ 4 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 4 ? null : 4" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Can I customize the system to fit my workflow?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 4" class="p-4 pt-0 text-sm text-jay-gray">
                    Absolutely. JAY ERP is highly customizable with custom fields, workflow automation, and API access for custom integrations. Our Professional and Enterprise plans include access to our customization team.
                </div>
            </div>
            <!-- FAQ 5 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 5 ? null : 5" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Where is the data hosted?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 5 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 5" class="p-4 pt-0 text-sm text-jay-gray">
                    We offer hosting in multiple regions including US, EU, and Asia-Pacific to ensure compliance with local data residency requirements. All data centers are Tier III certified with 99.9% uptime SLA.
                </div>
            </div>
            <!-- FAQ 6 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 6 ? null : 6" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Can I export my data if I decide to leave?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 6 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 6" class="p-4 pt-0 text-sm text-jay-gray">
                    Yes, you own your data and can export it at any time in CSV, Excel, or PDF formats. We also provide complete database backups upon request for Enterprise customers.
                </div>
            </div>
            <!-- FAQ 7 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 7 ? null : 7" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">Do you provide training for my team?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 7 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 7" class="p-4 pt-0 text-sm text-jay-gray">
                    Yes, we offer comprehensive training resources including video tutorials, documentation, and live webinars. Our Professional and Enterprise plans include dedicated onboarding specialists and custom training sessions.
                </div>
            </div>
            <!-- FAQ 8 -->
            <div class="border border-jay-border rounded">
                <button @click="activeFaq = activeFaq === 8 ? null : 8" class="w-full flex justify-between items-center p-4 text-left">
                    <span class="text-sm font-medium text-jay-slate">What is your SLA for support?</span>
                    <svg class="w-5 h-5 text-jay-gray transition-transform" :class="{ 'rotate-180': activeFaq === 8 }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeFaq === 8" class="p-4 pt-0 text-sm text-jay-gray">
                    Starter plans have email support with 24-hour response time. Professional plans include priority support with 4-hour response time. Enterprise plans have 24/7 phone support with 1-hour response time for critical issues.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="py-20 bg-jay-slate">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white">Ready to transform your business?</h2>
        <p class="mt-4 text-lg text-white/80 max-w-2xl mx-auto">Join 10,000+ businesses using JAY ERP to streamline operations, reduce costs, and drive growth.</p>
        <a href="<?php echo e(route('register')); ?>" class="mt-8 inline-block px-8 py-3 bg-white text-jay-slate font-medium rounded-md hover:bg-jay-light transition">Start Your Free Trial</a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-jay-light border-t border-jay-border pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <div class="flex items-center">
                    <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" rx="8" fill="#0F4C81"/>
                        <path d="M12 14H28V16H12V14ZM12 19H28V21H12V19ZM12 24H20V26H12V24Z" fill="white"/>
                    </svg>
                    <span class="ml-2 text-lg font-semibold text-jay-slate">JAY ERP</span>
                </div>
                <p class="mt-4 text-sm text-jay-gray">Unified business management software for growing businesses worldwide.</p>
            </div>
            <!-- Product Links -->
            <div>
                <h4 class="text-sm font-semibold text-jay-slate mb-4">Product</h4>
                <ul class="space-y-2">
                    <li><a href="#features" class="text-sm text-jay-gray hover:text-jay-accent">Features</a></li>
                    <li><a href="#modules" class="text-sm text-jay-gray hover:text-jay-accent">Modules</a></li>
                    <li><a href="#pricing" class="text-sm text-jay-gray hover:text-jay-accent">Pricing</a></li>
                    <li><a href="#demo" class="text-sm text-jay-gray hover:text-jay-accent">Watch Demo</a></li>
                </ul>
            </div>
            <!-- Support Links -->
            <div>
                <h4 class="text-sm font-semibold text-jay-slate mb-4">Support</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-jay-gray hover:text-jay-accent">Help Center</a></li>
                    <li><a href="#" class="text-sm text-jay-gray hover:text-jay-accent">Documentation</a></li>
                    <li><a href="#" class="text-sm text-jay-gray hover:text-jay-accent">API Reference</a></li>
                    <li><a href="#" class="text-sm text-jay-gray hover:text-jay-accent">Contact Support</a></li>
                </ul>
            </div>
            <!-- Contact Details -->
            <div>
                <h4 class="text-sm font-semibold text-jay-slate mb-4">Contact</h4>
                <ul class="space-y-2 text-sm text-jay-gray">
                    <li>123 Business Ave, Suite 100</li>
                    <li>San Francisco, CA 94107</li>
                    <li>support@jayerp.com</li>
                    <li>+1 (800) 123-4567</li>
                </ul>
            </div>
        </div>
        <!-- Bottom Bar -->
        <div class="mt-12 pt-8 border-t border-jay-border flex flex-col md:flex-row justify-between items-center">
            <div class="text-sm text-jay-gray">© <?php echo e(date('Y')); ?> JAY ERP. All rights reserved.</div>
            <div class="flex gap-4 mt-4 md:mt-0">
                <a href="#" class="text-sm text-jay-gray hover:text-jay-accent">Privacy Policy</a>
                <a href="#" class="text-sm text-jay-gray hover:text-jay-accent">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\jay erp\resources\views\landing\index.blade.php ENDPATH**/ ?>