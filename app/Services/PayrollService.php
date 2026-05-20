<?php

namespace App\Services;

use App\Models\PayrollRun;
use App\Models\Employee;
use App\Models\PayrollEntry;
use App\Models\Loan;
use App\Models\Company;
use App\Models\SalaryComponent;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollService
{
    private $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function createRun(array $data)
    {
        return DB::transaction(function () use ($data) {
            return PayrollRun::create([
                'company_id' => $data['company_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function computeEntry(string $payrollRunId, string $employeeId)
    {
        return DB::transaction(function () use ($payrollRunId, $employeeId) {
            $payrollRun = PayrollRun::findOrFail($payrollRunId);
            $employee = Employee::findOrFail($employeeId);
            $salaryComponents = SalaryComponent::where('employee_id', $employeeId)->get();
            $basicSalary = $salaryComponents->where('type', 'basic')->sum('amount');
            $allowances = $salaryComponents->where('type', 'allowance')->sum('amount');
            $grossEarnings = $basicSalary + $allowances;
            $tax = $this->calculateTax($payrollRun->company_id, $grossEarnings);
            $socialSecurity = $grossEarnings * 0.05;
            $loanDeduction = $this->calculateLoanDeduction($employeeId);
            $totalDeductions = $tax + $socialSecurity + $loanDeduction;
            $netPay = $grossEarnings - $totalDeductions;
            $payrollEntry = PayrollEntry::updateOrCreate(
                ['payroll_run_id' => $payrollRunId, 'employee_id' => $employeeId],
                [
                    'basic_salary' => $basicSalary,
                    'allowances' => $allowances,
                    'gross_earnings' => $grossEarnings,
                    'tax_deduction' => $tax,
                    'social_security_deduction' => $socialSecurity,
                    'loan_deduction' => $loanDeduction,
                    'total_deductions' => $totalDeductions,
                    'net_pay' => $netPay,
                    'status' => 'computed',
                ]
            );
            return $payrollEntry;
        });
    }

    public function processRun(string $payrollRunId)
    {
        return DB::transaction(function () use ($payrollRunId) {
            $payrollRun = PayrollRun::with('company.employees')->findOrFail($payrollRunId);
            $employees = $payrollRun->company->employees;
            foreach ($employees as $employee) {
                $this->computeEntry($payrollRunId, $employee->id);
            }
            $this->journalEntryService->createFromPayroll($payrollRunId);
            $payrollRun->update(['status' => 'processed', 'processed_at' => now()]);
            return $payrollRun;
        });
    }

    public function calculateTax(string $companyId, $grossSalary)
    {
        $company = Company::findOrFail($companyId);
        $taxSlabs = $company->tax_slabs ?? [];
        $tax = 0;
        $remaining = $grossSalary;
        foreach ($taxSlabs as $slab) {
            $min = $slab['min'];
            $max = $slab['max'] ?? null;
            $rate = $slab['rate'];
            if ($remaining <= 0) break;
            $taxableInSlab = 0;
            if ($max === null) {
                $taxableInSlab = max($remaining, 0);
            } else {
                $slabRange = $max - $min;
                $taxableInSlab = min($remaining, $slabRange);
            }
            $tax += $taxableInSlab * ($rate / 100);
            $remaining -= $taxableInSlab;
        }
        return round($tax, 2);
    }

    public function calculateLoanDeduction(string $employeeId)
    {
        return Loan::where('employee_id', $employeeId)
            ->where('status', 'active')
            ->sum('monthly_deduction');
    }

    public function generatePayslip(string $payrollEntryId)
    {
        $payrollEntry = PayrollEntry::with(['employee', 'payrollRun.company'])->findOrFail($payrollEntryId);
        $pdf = Pdf::loadView('payroll.payslip', ['entry' => $payrollEntry]);
        return $pdf->download("payslip-{$payrollEntry->employee->id}-{$payrollEntry->payrollRun->start_date}.pdf");
    }

    public function generateBankTransferFile(string $payrollRunId)
    {
        $entries = PayrollEntry::with('employee.bankAccount')->where('payroll_run_id', $payrollRunId)->get();
        $csv = "Bank Account Number,Employee Name,Amount,Reference\n";
        foreach ($entries as $entry) {
            $bankAccount = $entry->employee->bankAccount->account_number ?? '';
            $csv .= "{$bankAccount},{$entry->employee->name},{$entry->net_pay},Payroll {$entry->payrollRun->start_date}\n";
        }
        return $csv;
    }
}
