<?php

namespace App\Services;

use App\Models\AnnaAiAgentAction;
use Illuminate\Support\Facades\DB;

class AnnaAiAgentActionExecutor
{
    protected $company;
    protected $user;

    public function __construct()
    {
        $this->company = $this->getCompany();
        $this->user = auth()->user();
    }

    public function execute(array $actions): array
    {
        $results = [];
        foreach ($actions as $action) {
            $results[] = $this->executeSingle($action);
        }
        return $results;
    }

    public function executeSingle(array $action): array
    {
        $type = $action['type'] ?? '';
        $module = $action['module'] ?? '';
        $data = $action['data'] ?? [];

        $agentAction = AnnaAiAgentAction::create([
            'action_type' => $type,
            'module' => $module,
            'payload' => $action,
            'status' => 'running',
            'user_id' => $this->user?->id,
            'company_id' => $this->company?->id,
        ]);

        try {
            $result = match($type) {
                'create' => $this->handleCreate($module, $data),
                'update' => $this->handleUpdate($module, $data),
                'delete' => $this->handleDelete($module, $data),
                'navigate' => $this->handleNavigate($module, $data),
                'query' => $this->handleQuery($module, $data),
                default => ['success' => false, 'message' => "Unknown action type: {$type}"],
            };

            $agentAction->update([
                'status' => $result['success'] ? 'completed' : 'failed',
                'result' => $result,
                'record_id' => $result['record_id'] ?? null,
            ]);

            return $result;
        } catch (\Exception $e) {
            $agentAction->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
                'result' => ['success' => false, 'message' => $e->getMessage()],
            ]);

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    protected function handleCreate(string $module, array $data): array
    {
        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return ['success' => false, 'message' => "Unknown module: {$module}"];
        }

        $data['company_id'] = $this->company->id;

        if (method_exists($modelClass, 'boot')) {
            $record = $modelClass::create($data);
        } else {
            $record = DB::table($this->getTable($module))->insert(array_merge($data, [
                'id' => \Illuminate\Support\Str::ulid()->toString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        return [
            'success' => true,
            'message' => "Created {$module} successfully",
            'record_id' => ($record ?? null)?->id ?? null,
            'record' => ($record ?? null)?->toArray() ?? null,
        ];
    }

    protected function handleUpdate(string $module, array $data): array
    {
        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return ['success' => false, 'message' => "Unknown module: {$module}"];
        }

        $id = $data['id'] ?? null;
        if (!$id) {
            return ['success' => false, 'message' => "Missing ID for update"];
        }

        unset($data['id']);

        $record = $modelClass::where('id', $id)
            ->where('company_id', $this->company->id)
            ->first();

        if (!$record) {
            return ['success' => false, 'message' => "Record not found"];
        }

        $record->update($data);

        return [
            'success' => true,
            'message' => "Updated {$module} successfully",
            'record_id' => $id,
        ];
    }

    protected function handleDelete(string $module, array $data): array
    {
        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return ['success' => false, 'message' => "Unknown module: {$module}"];
        }

        $id = $data['id'] ?? null;
        if (!$id) {
            return ['success' => false, 'message' => "Missing ID for delete"];
        }

        $record = $modelClass::where('id', $id)
            ->where('company_id', $this->company->id)
            ->first();

        if (!$record) {
            return ['success' => false, 'message' => "Record not found"];
        }

        $record->delete();

        return [
            'success' => true,
            'message' => "Deleted {$module} successfully",
        ];
    }

    protected function handleNavigate(string $module, array $data): array
    {
        $route = $data['route'] ?? $this->getRoute($module);
        if (!$route) {
            return ['success' => false, 'message' => "No route found for: {$module}"];
        }

        return [
            'success' => true,
            'message' => "Navigate to {$module}",
            'url' => url($route),
            'route' => $route,
            'action' => 'navigate',
        ];
    }

    protected function handleQuery(string $module, array $data): array
    {
        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return ['success' => false, 'message' => "Unknown module: {$module}"];
        }

        $query = $modelClass::where('company_id', $this->company->id);

        if (!empty($data['filters'])) {
            foreach ($data['filters'] as $field => $value) {
                if (is_array($value)) {
                    $query->where($field, $value['operator'] ?? '=', $value['value']);
                } else {
                    $query->where($field, 'like', "%{$value}%");
                }
            }
        }

        if (!empty($data['limit'])) {
            $query->limit($data['limit']);
        }

        if (!empty($data['order_by'])) {
            $query->orderBy($data['order_by'], $data['order_dir'] ?? 'desc');
        }

        $records = $query->get()->map(function($r) {
            return $r->toArray();
        })->toArray();

        return [
            'success' => true,
            'message' => "Found " . count($records) . " {$module} records",
            'count' => count($records),
            'data' => $records,
        ];
    }

    protected function resolveModel(string $module): ?string
    {
        $map = [
            'lead' => \App\Models\Lead::class,
            'leads' => \App\Models\Lead::class,
            'customer' => \App\Models\Customer::class,
            'customers' => \App\Models\Customer::class,
            'quote' => \App\Models\Quote::class,
            'quotes' => \App\Models\Quote::class,
            'sales_order' => \App\Models\SalesOrder::class,
            'sales_orders' => \App\Models\SalesOrder::class,
            'invoice' => \App\Models\Invoice::class,
            'invoices' => \App\Models\Invoice::class,
            'payment' => \App\Models\Payment::class,
            'payments' => \App\Models\Payment::class,
            'vendor' => \App\Models\Vendor::class,
            'vendors' => \App\Models\Vendor::class,
            'purchase_order' => \App\Models\PurchaseOrder::class,
            'purchase_orders' => \App\Models\PurchaseOrder::class,
            'bill' => \App\Models\Bill::class,
            'bills' => \App\Models\Bill::class,
            'expense' => \App\Models\Expense::class,
            'expenses' => \App\Models\Expense::class,
            'product' => \App\Models\Product::class,
            'products' => \App\Models\Product::class,
            'product_category' => \App\Models\ProductCategory::class,
            'product_categories' => \App\Models\ProductCategory::class,
            'warehouse' => \App\Models\Warehouse::class,
            'warehouses' => \App\Models\Warehouse::class,
            'batch' => \App\Models\Batch::class,
            'batches' => \App\Models\Batch::class,
            'work_order' => \App\Models\WorkOrder::class,
            'work_orders' => \App\Models\WorkOrder::class,
            'bill_of_material' => \App\Models\BillOfMaterial::class,
            'bill_of_materials' => \App\Models\BillOfMaterial::class,
            'work_center' => \App\Models\WorkCenter::class,
            'work_centers' => \App\Models\WorkCenter::class,
            'employee' => \App\Models\Employee::class,
            'employees' => \App\Models\Employee::class,
            'department' => \App\Models\Department::class,
            'departments' => \App\Models\Department::class,
            'attendance' => \App\Models\Attendance::class,
            'attendances' => \App\Models\Attendance::class,
            'leave_application' => \App\Models\LeaveApplication::class,
            'leave_applications' => \App\Models\LeaveApplication::class,
            'leave_type' => \App\Models\LeaveType::class,
            'leave_types' => \App\Models\LeaveType::class,
            'payroll_run' => \App\Models\PayrollRun::class,
            'payroll_runs' => \App\Models\PayrollRun::class,
            'loan' => \App\Models\Loan::class,
            'loans' => \App\Models\Loan::class,
            'expense_claim' => \App\Models\ExpenseClaim::class,
            'expense_claims' => \App\Models\ExpenseClaim::class,
            'project' => \App\Models\Project::class,
            'projects' => \App\Models\Project::class,
            'task' => \App\Models\Task::class,
            'tasks' => \App\Models\Task::class,
            'milestone' => \App\Models\Milestone::class,
            'milestones' => \App\Models\Milestone::class,
            'chart_of_account' => \App\Models\ChartOfAccount::class,
            'chart_of_accounts' => \App\Models\ChartOfAccount::class,
            'journal_entry' => \App\Models\JournalEntry::class,
            'journal_entries' => \App\Models\JournalEntry::class,
            'bank_account' => \App\Models\BankAccount::class,
            'bank_accounts' => \App\Models\BankAccount::class,
            'budget' => \App\Models\Budget::class,
            'budgets' => \App\Models\Budget::class,
            'cost_center' => \App\Models\CostCenter::class,
            'cost_centers' => \App\Models\CostCenter::class,
            'tax' => \App\Models\Tax::class,
            'taxes' => \App\Models\Tax::class,
            'document' => \App\Models\Document::class,
            'documents' => \App\Models\Document::class,
            'document_folder' => \App\Models\DocumentFolder::class,
            'document_folders' => \App\Models\DocumentFolder::class,
            'holiday' => \App\Models\Holiday::class,
            'holidays' => \App\Models\Holiday::class,
            'shift' => \App\Models\Shift::class,
            'shifts' => \App\Models\Shift::class,
            'applicant' => \App\Models\Applicant::class,
            'applicants' => \App\Models\Applicant::class,
            'interview' => \App\Models\Interview::class,
            'interviews' => \App\Models\Interview::class,
            'job_position' => \App\Models\JobPosition::class,
            'job_positions' => \App\Models\JobPosition::class,
            'timesheet' => \App\Models\Timesheet::class,
            'timesheets' => \App\Models\Timesheet::class,
        ];

        return $map[strtolower($module)] ?? null;
    }

    protected function getTable(string $module): string
    {
        return \Illuminate\Support\Str::plural(strtolower($module));
    }

    protected function getRoute(string $module): ?string
    {
        $map = [
            'leads' => '/sales/leads',
            'customers' => '/sales/customers',
            'quotes' => '/sales/quotes',
            'sales_orders' => '/sales/sales-orders',
            'invoices' => '/sales/invoices',
            'payments' => '/sales/payments',
            'vendors' => '/purchase/vendors',
            'purchase_orders' => '/purchase/purchase-orders',
            'bills' => '/purchase/bills',
            'expenses' => '/purchase/expenses',
            'products' => '/inventory/products',
            'product_categories' => '/inventory/product-categories',
            'warehouses' => '/inventory/warehouses',
            'batches' => '/inventory/batches',
            'work_orders' => '/manufacturing/work-orders',
            'bill_of_materials' => '/manufacturing/bill-of-materials',
            'work_centers' => '/manufacturing/work-centers',
            'employees' => '/hr/employees',
            'departments' => '/hr/departments',
            'attendance' => '/hr/attendances',
            'leave_applications' => '/hr/leave-applications',
            'payroll_runs' => '/hr/payroll-runs',
            'projects' => '/projects',
            'tasks' => '/projects/tasks',
            'milestones' => '/projects/milestones',
            'chart_of_accounts' => '/finance/chart-of-accounts',
            'journal_entries' => '/finance/journal-entries',
            'bank_accounts' => '/finance/bank-accounts',
            'budgets' => '/finance/budgets',
            'documents' => '/documents',
        ];

        return $map[strtolower($module)] ?? null;
    }

    protected function getCompany(): ?\App\Models\Company
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            return \App\Models\Company::find($companyId);
        }
        return $this->user?->companies->first();
    }
}
