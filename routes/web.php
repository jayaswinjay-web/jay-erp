<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\CreditNoteController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\WorkCenterController;
use App\Http\Controllers\BillOfMaterialController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\QualityChecklistController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\SalaryComponentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ExpenseClaimController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\DocumentFolderController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\IntegrationConfigController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\EmailSettingsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SetupWizardController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('landing.index');
});

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'web'])->group(function () {
    // Dashboard with Livewire component
    Route::get('/dashboard', function() {
        return view('dashboard.index');
    })->name('dashboard');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('sales')->group(function () {
        Route::resource('leads', LeadController::class);
        Route::get('leads/kanban', [LeadController::class, 'kanban'])->name('leads.kanban');
        Route::post('leads/{lead}/convert-to-customer', [LeadController::class, 'convertToCustomer'])->name('leads.convert-to-customer');
        Route::resource('customers', CustomerController::class);
        Route::get('customers/{customer}/transactions', [CustomerController::class, 'transactions'])->name('customers.transactions');
        Route::get('customers/{customer}/portal-link', [CustomerController::class, 'portalLink'])->name('customers.portal-link');
        Route::resource('quotes', QuoteController::class);
        Route::post('quotes/{quote}/convert-to-sales-order', [QuoteController::class, 'convertToSalesOrder'])->name('quotes.convert-to-sales-order');
        Route::resource('sales-orders', SalesOrderController::class);
        Route::post('sales-orders/{sales_order}/convert-to-invoice', [SalesOrderController::class, 'convertToInvoice'])->name('sales-orders.convert-to-invoice');
        Route::resource('invoices', InvoiceController::class);
        Route::post('invoices/{invoice}/post', [InvoiceController::class, 'post'])->name('invoices.post');
        Route::post('invoices/{invoice}/send-email', [InvoiceController::class, 'sendEmail'])->name('invoices.send-email');
        Route::post('invoices/{invoice}/record-payment', [InvoiceController::class, 'recordPayment'])->name('invoices.record-payment');
        Route::get('invoices/{invoice}/generate-pdf', [InvoiceController::class, 'generatePdf'])->name('invoices.generate-pdf');
        Route::post('invoices/mark-overdue', [InvoiceController::class, 'markOverdue'])->name('invoices.mark-overdue');
        Route::resource('payments', PaymentController::class);
        Route::resource('credit-notes', CreditNoteController::class);
    });

    Route::prefix('purchase')->group(function () {
        Route::resource('vendors', VendorController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::post('purchase-orders/{purchase_order}/convert-to-goods-receipt', [PurchaseOrderController::class, 'convertToGoodsReceipt'])->name('purchase-orders.convert-to-goods-receipt');
        Route::post('purchase-orders/{purchase_order}/receive-goods', [PurchaseOrderController::class, 'receiveGoods'])->name('purchase-orders.receive-goods');
        Route::resource('bills', BillController::class);
        Route::post('bills/{bill}/approve', [BillController::class, 'approve'])->name('bills.approve');
        Route::post('bills/{bill}/reject', [BillController::class, 'reject'])->name('bills.reject');
        Route::get('bills/{bill}/three-way-matching', [BillController::class, 'threeWayMatching'])->name('bills.three-way-matching');
        Route::resource('expenses', ExpenseController::class);
        Route::post('expenses/{expense}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
        Route::post('expenses/{expense}/reject', [ExpenseController::class, 'reject'])->name('expenses.reject');
    });

    Route::prefix('inventory')->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
        Route::resource('product-categories', ProductCategoryController::class);
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('stocks', StockController::class)->only(['index']);
        Route::post('stocks/receive', [StockController::class, 'receive'])->name('stocks.receive');
        Route::post('stocks/issue', [StockController::class, 'issue'])->name('stocks.issue');
        Route::post('stocks/transfer', [StockController::class, 'transfer'])->name('stocks.transfer');
        Route::post('stocks/adjust', [StockController::class, 'adjust'])->name('stocks.adjust');
        Route::resource('batches', BatchController::class);
    });

    Route::prefix('manufacturing')->group(function () {
        Route::resource('work-centers', WorkCenterController::class);
        Route::resource('bill-of-materials', BillOfMaterialController::class);
        Route::resource('work-orders', WorkOrderController::class);
        Route::post('work-orders/{work_order}/start-production', [WorkOrderController::class, 'startProduction'])->name('work-orders.start-production');
        Route::post('work-orders/{work_order}/complete-production', [WorkOrderController::class, 'completeProduction'])->name('work-orders.complete-production');
        Route::post('work-orders/{work_order}/quality-check', [WorkOrderController::class, 'qualityCheck'])->name('work-orders.quality-check');
        Route::resource('quality-checklists', QualityChecklistController::class);
    });

    Route::prefix('finance')->name('finance.')->group(function () {
        Route::resource('chart-of-accounts', ChartOfAccountController::class);
        Route::resource('journal-entries', JournalEntryController::class);
        Route::post('journal-entries/{journal_entry}/post', [JournalEntryController::class, 'post'])->name('journal-entries.post');
        Route::get('journal-entries/trial-balance', [JournalEntryController::class, 'trialBalance'])->name('journal-entries.trial-balance');
        Route::get('journal-entries/profit-and-loss', [JournalEntryController::class, 'profitAndLoss'])->name('journal-entries.profit-and-loss');
        Route::get('journal-entries/balance-sheet', [JournalEntryController::class, 'balanceSheet'])->name('journal-entries.balance-sheet');
        Route::get('journal-entries/cash-flow', [JournalEntryController::class, 'cashFlow'])->name('journal-entries.cash-flow');
        Route::resource('bank-accounts', BankAccountController::class);
        Route::post('bank-accounts/{bank_account}/reconcile', [BankAccountController::class, 'reconcile'])->name('bank-accounts.reconcile');
        Route::resource('budgets', BudgetController::class);
        Route::resource('cost-centers', CostCenterController::class);
        Route::resource('taxes', TaxController::class);
        Route::get('bank-reconciliation', function() { return view('finance.bank-reconciliation.index'); })->name('finance.bank-reconciliation');
        Route::get('financial-reports', function() { return view('finance.financial-reports.index'); })->name('finance.financial-reports');
        Route::get('payments', [PaymentController::class, 'financeIndex'])->name('payments.index');
        Route::get('payments/upi/{invoice}', [PaymentController::class, 'upiForm'])->name('payments.upi');
        Route::post('payments/upi/process', [PaymentController::class, 'processUpiPayment'])->name('payments.upi.process');
        Route::post('payments/upi/confirm', [PaymentController::class, 'confirmPayment'])->name('payments.upi.confirm');
    });

    Route::prefix('hr')->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('employees', EmployeeController::class);
        Route::get('employees/org-chart', [EmployeeController::class, 'orgChart'])->name('employees.org-chart');
        Route::resource('attendances', AttendanceController::class)->only(['index']);
        Route::post('attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.check-in');
        Route::post('attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.check-out');
        Route::get('attendances/report', [AttendanceController::class, 'report'])->name('attendances.report');
        Route::resource('shifts', ShiftController::class);
        Route::resource('leave-types', LeaveTypeController::class);
        Route::resource('leave-applications', LeaveApplicationController::class);
        Route::post('leave-applications/{leave_application}/approve', [LeaveApplicationController::class, 'approve'])->name('leave-applications.approve');
        Route::post('leave-applications/{leave_application}/reject', [LeaveApplicationController::class, 'reject'])->name('leave-applications.reject');
        Route::get('leave-applications/calendar', [LeaveApplicationController::class, 'calendar'])->name('leave-applications.calendar');
        Route::resource('holidays', HolidayController::class);
        Route::resource('payroll-runs', PayrollRunController::class);
        Route::post('payroll-runs/{payroll_run}/process', [PayrollRunController::class, 'process'])->name('payroll-runs.process');
        Route::post('payroll-runs/{payroll_run}/generate-payslips', [PayrollRunController::class, 'generatePayslips'])->name('payroll-runs.generate-payslips');
        Route::get('payroll-runs/{payroll_run}/bank-transfer-file', [PayrollRunController::class, 'bankTransferFile'])->name('payroll-runs.bank-transfer-file');
        Route::resource('salary-components', SalaryComponentController::class);
        Route::resource('loans', LoanController::class);
        Route::post('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::resource('expense-claims', ExpenseClaimController::class);
        Route::post('expense-claims/{expense_claim}/approve', [ExpenseClaimController::class, 'approve'])->name('expense-claims.approve');
        Route::post('expense-claims/{expense_claim}/reject', [ExpenseClaimController::class, 'reject'])->name('expense-claims.reject');
        Route::get('recruitment', function() { return view('hr.recruitment.index'); })->name('hr.recruitment');
        Route::resource('job-positions', JobPositionController::class);
        Route::get('job-positions/careers-page', [JobPositionController::class, 'careersPage'])->name('job-positions.careers-page');
        Route::resource('applicants', ApplicantController::class);
        Route::get('applicants/kanban', [ApplicantController::class, 'kanban'])->name('applicants.kanban');
        Route::post('applicants/{applicant}/schedule-interview', [ApplicantController::class, 'scheduleInterview'])->name('applicants.schedule-interview');
        Route::post('applicants/{applicant}/send-offer', [ApplicantController::class, 'sendOffer'])->name('applicants.send-offer');
        Route::resource('interviews', InterviewController::class);
    });

    Route::prefix('projects')->group(function () {
        Route::get('/', function () { return \Illuminate\Support\Facades\Redirect::to('/projects/projects'); });
        Route::resource('projects', ProjectController::class);
        Route::get('projects/kanban', [ProjectController::class, 'kanban'])->name('projects.kanban');
        Route::get('projects/gantt', [ProjectController::class, 'gantt'])->name('projects.gantt');
        Route::get('projects/{project}/profitability', [ProjectController::class, 'profitability'])->name('projects.profitability');
        Route::resource('tasks', TaskController::class);
        Route::resource('milestones', MilestoneController::class);
        Route::resource('timesheets', TimesheetController::class);
        Route::post('timesheets/{timesheet}/approve', [TimesheetController::class, 'approve'])->name('timesheets.approve');
        Route::post('timesheets/{timesheet}/reject', [TimesheetController::class, 'reject'])->name('timesheets.reject');
    });

    Route::prefix('documents')->group(function () {
        Route::get('/', function () { return \Illuminate\Support\Facades\Redirect::to('/documents/documents'); });
        Route::resource('folders', DocumentFolderController::class);
        Route::resource('documents', DocumentController::class);
        Route::get('documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
        Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::post('documents/{document}/share', [DocumentController::class, 'share'])->name('documents.share');
        Route::post('documents/{document}/upload-version', [DocumentController::class, 'uploadVersion'])->name('documents.upload-version');
    });

    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index');
        Route::post('generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::post('export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::post('export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    });

    Route::prefix('settings')->group(function () {
        Route::get('/', function() {
            if (!auth()->user()->hasAnyRole(['Super Admin', 'Enterprise Admin'])) {
                abort(403, 'Access denied');
            }
            return view('settings.index');
        })->name('settings.index');
        
        Route::get('roles', function() {
            return view('settings.roles');
        })->middleware('role:Super Admin')->name('settings.roles');
        
        Route::resource('notifications', NotificationController::class)->only(['index']);
        Route::post('notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
        Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
        Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
        Route::resource('workflows', WorkflowController::class)->middleware('role:Super Admin|Enterprise Admin');
        Route::resource('integration-configs', IntegrationConfigController::class)->middleware('role:Super Admin|Enterprise Admin');
        Route::resource('payment-gateways', PaymentGatewayController::class)->middleware('role:Super Admin|Enterprise Admin');
        Route::post('payment-gateways/{paymentGateway}/toggle-active', [PaymentGatewayController::class, 'toggleActive'])->middleware('role:Super Admin|Enterprise Admin')->name('settings.payment-gateways.toggle-active');
        Route::get('company/edit', [CompanySettingsController::class, 'edit'])->name('settings.company.edit');
        Route::post('company/update', [CompanySettingsController::class, 'update'])->name('settings.company.update');
        Route::resource('users', UserManagementController::class)->middleware('role:Super Admin|Enterprise Admin');
        Route::get('roles-permissions', [RolePermissionController::class, 'index'])->middleware('role:Super Admin')->name('roles-permissions.index');
        Route::post('roles-permissions/store', [RolePermissionController::class, 'store'])->middleware('role:Super Admin')->name('roles-permissions.store');
        Route::post('roles-permissions/update', [RolePermissionController::class, 'update'])->middleware('role:Super Admin')->name('roles-permissions.update');
        Route::get('email/edit', [EmailSettingsController::class, 'edit'])->name('settings.email.edit');
        Route::post('email/update', [EmailSettingsController::class, 'update'])->name('settings.email.update');
        Route::post('email/test', [EmailSettingsController::class, 'testEmail'])->name('settings.email.test');
        
        // Super Admin Routes
        Route::get('super-admin', [CompanySettingsController::class, 'superAdminDashboard'])->name('super-admin.dashboard');
        Route::get('super-admin/companies', [CompanySettingsController::class, 'superAdmin'])->name('super-admin.companies');
        Route::get('super-admin/companies/{id}', [CompanySettingsController::class, 'companyDetail'])->name('super-admin.company.detail');
        Route::post('super-admin/companies/{id}/status', [CompanySettingsController::class, 'companyUpdateStatus'])->name('super-admin.company.status');
        Route::post('super-admin/companies/{id}/delete', [CompanySettingsController::class, 'companyDelete'])->name('super-admin.company.delete');
        Route::get('super-admin/promo-codes', [CompanySettingsController::class, 'promoCodes'])->name('super-admin.promo-codes');
        Route::post('super-admin/promo-codes', [CompanySettingsController::class, 'promoCodesCreate'])->name('super-admin.promo-codes.create');
        Route::post('super-admin/promo-codes/{id}/delete', [CompanySettingsController::class, 'promoCodeDelete'])->name('super-admin.promo-codes.delete');
    });

    Route::prefix('anna-ai')->group(function () {
        Route::get('/dashboard', function() {
            return view('anna-ai.dashboard');
        })->name('anna-ai.dashboard');
        Route::get('/settings', function() {
            return view('anna-ai.settings');
        })->name('anna-ai.settings');
    });

    Route::prefix('setup')->group(function () {
        Route::get('/', [SetupWizardController::class, 'index'])->name('setup.index');
        Route::post('step1', [SetupWizardController::class, 'step1'])->name('setup.step1');
        Route::post('step2', [SetupWizardController::class, 'step2'])->name('setup.step2');
        Route::post('step3', [SetupWizardController::class, 'step3'])->name('setup.step3');
        Route::get('complete', [SetupWizardController::class, 'complete'])->name('setup.complete');
    });
});

Route::middleware(['guest'])->group(function () {
    Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);
    Route::get('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
    Route::get('verify-email', [\App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [\App\Http\Controllers\Auth\VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('verify-email/resend', [\App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');
});
