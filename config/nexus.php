<?php
return [
    'name' => env('APP_NAME', 'JAY ERP'),
    'company' => [
        'name' => env('COMPANY_NAME', 'JAY ERP'),
        'logo' => null,
        'favicon' => null,
        'accent_color' => env('ACCENT_COLOR', '#0F4C81'),
    ],
    'modules' => [
        'dashboard' => ['enabled' => true, 'name' => 'Dashboard', 'icon' => 'dashboard'],
        'sales' => ['enabled' => true, 'name' => 'Sales', 'icon' => 'sales'],
        'purchase' => ['enabled' => true, 'name' => 'Purchase', 'icon' => 'purchase'],
        'inventory' => ['enabled' => true, 'name' => 'Inventory', 'icon' => 'inventory'],
        'manufacturing' => ['enabled' => true, 'name' => 'Manufacturing', 'icon' => 'manufacturing'],
        'finance' => ['enabled' => true, 'name' => 'Finance', 'icon' => 'finance'],
        'hr' => ['enabled' => true, 'name' => 'HR', 'icon' => 'hr'],
        'projects' => ['enabled' => true, 'name' => 'Projects', 'icon' => 'projects'],
        'documents' => ['enabled' => true, 'name' => 'Documents', 'icon' => 'documents'],
        'reports' => ['enabled' => true, 'name' => 'Reports', 'icon' => 'reports'],
        'settings' => ['enabled' => true, 'name' => 'Settings', 'icon' => 'settings'],
    ],
    'pricing' => [
        'starter' => ['price' => 29, 'period' => 'monthly'],
        'professional' => ['price' => 79, 'period' => 'monthly'],
        'enterprise' => ['price' => 149, 'period' => 'monthly'],
    ],
    'pagination' => 25,
    'date_format' => 'Y-m-d',
    'currency' => 'USD',
    'currency_symbol' => '$',
    'fiscal_year_start' => 1,
    'timezone' => 'UTC',
];
