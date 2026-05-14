<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnnaAiSkill;
use App\Models\AnnaAiTemplate;

class AnnaAiSkillsSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'name' => 'Sales Intelligence',
                'description' => 'Provides insights about sales data including invoices, customers, leads, quotes, and revenue',
                'category' => 'sales',
                'triggers' => ['invoice', 'customer', 'lead', 'quote', 'revenue', 'sales', 'payment', 'receivable'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Finance Analyzer',
                'description' => 'Analyzes financial data including profit, expenses, cash flow, budgets, and financial reports',
                'category' => 'finance',
                'triggers' => ['profit', 'expense', 'cash flow', 'budget', 'financial', 'balance sheet', 'trial balance', 'p&l'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Inventory Tracker',
                'description' => 'Tracks inventory data including products, stock levels, warehouses, and batches',
                'category' => 'inventory',
                'triggers' => ['product', 'stock', 'inventory', 'warehouse', 'batch', 'item'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'HR Assistant',
                'description' => 'Helps with HR data including employees, attendance, leave, payroll, and recruitment',
                'category' => 'hr',
                'triggers' => ['employee', 'attendance', 'leave', 'payroll', 'department', 'salary', 'recruitment', 'applicant'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Purchase Manager',
                'description' => 'Manages purchase data including vendors, purchase orders, bills, and suppliers',
                'category' => 'purchase',
                'triggers' => ['vendor', 'purchase order', 'bill', 'supplier', 'procurement', 'payable'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Project Tracker',
                'description' => 'Tracks project data including projects, tasks, milestones, and timesheets',
                'category' => 'projects',
                'triggers' => ['project', 'task', 'milestone', 'timesheet', 'project status'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Production Monitor',
                'description' => 'Monitors manufacturing data including work orders, BOM, work centers, and quality',
                'category' => 'manufacturing',
                'triggers' => ['work order', 'production', 'bom', 'bill of material', 'work center', 'quality', 'manufacturing'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Chart Generator',
                'description' => 'Generates visual charts and graphs from ERP data for analysis',
                'category' => 'analytics',
                'triggers' => ['chart', 'graph', 'visualize', 'visualization', 'plot', 'diagram', 'show me a', 'dashboard', 'trend'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Prediction Engine',
                'description' => 'Provides predictive analytics including revenue forecasts, cash flow predictions, and trend analysis',
                'category' => 'analytics',
                'triggers' => ['predict', 'forecast', 'trend', 'projection', 'estimate', 'future', 'expect'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Navigation Agent',
                'description' => 'Helps navigate through JAY ERP pages and open specific modules',
                'category' => 'navigation',
                'triggers' => ['go to', 'open', 'navigate to', 'show me', 'take me to'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Record Creator',
                'description' => 'Opens forms to create new records like invoices, customers, leads, products, etc.',
                'category' => 'actions',
                'triggers' => ['create', 'new invoice', 'new customer', 'new lead', 'new product', 'add'],
                'parameters' => [],
                'is_active' => true,
            ],
            [
                'name' => 'Report Generator',
                'description' => 'Generates reports and summaries for various ERP modules',
                'category' => 'reports',
                'triggers' => ['report', 'summary', 'generate report', 'financial report'],
                'parameters' => [],
                'is_active' => true,
            ],
        ];

        foreach ($skills as $skill) {
            AnnaAiSkill::create($skill);
        }

        $templates = [
            [
                'name' => 'Welcome Message',
                'description' => 'Default greeting response',
                'template_type' => 'greeting',
                'content' => [
                    'keywords' => ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening'],
                    'response' => "Hello! I'm Anna AI, your intelligent assistant for JAY ERP.\n\nI can help you with:\n\n- **Sales:** View leads, customers, invoices, revenue trends\n- **Finance:** Check financial reports, cash flow, budgets\n- **Inventory:** Stock levels, product info, warehouse status\n- **HR:** Employee info, attendance, leave, payroll\n- **Purchase:** Vendors, purchase orders, bills\n- **Projects:** Project status, tasks, milestones\n- **Manufacturing:** Work orders, BOM, production status\n- **Analytics:** Generate charts, forecasts, and predictions\n- **Actions:** Navigate to pages, create records, generate reports\n\nHow can I help you today?",
                ],
                'company_id' => null,
            ],
            [
                'name' => 'Help Response',
                'description' => 'Help and capabilities information',
                'template_type' => 'help',
                'content' => [
                    'keywords' => ['help', 'what can you do', 'capabilities', 'features'],
                    'response' => "I'm Anna AI, and I can assist you with:\n\n**Data Queries:** Ask about any ERP data - invoices, customers, inventory, employees, etc.\n\n**Charts & Analytics:** Say 'show me a chart of...' to generate visualizations\n\n**Predictions:** Ask for revenue forecasts, cash flow predictions, or trend analysis\n\n**Navigation:** Say 'go to...' or 'open...' to navigate within JAY ERP\n\n**Reports:** Request summaries and reports for any module\n\n**Actions:** Create records, update statuses, and perform common tasks\n\nTry asking: 'What's our revenue this month?' or 'Show me a chart of sales trends'",
                ],
                'company_id' => null,
            ],
        ];

        foreach ($templates as $template) {
            AnnaAiTemplate::create($template);
        }
    }
}
