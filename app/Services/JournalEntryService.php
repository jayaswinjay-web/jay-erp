<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PayrollRun;
use App\Models\Bill;
use App\Models\Expense;
use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\DB;

class JournalEntryService
{
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $lines = $data['lines'] ?? [];
            if (!$this->validateBalance($lines)) {
                throw new \Exception('Journal entry is not balanced: debits must equal credits');
            }
            $journalEntry = JournalEntry::create([
                'company_id' => $data['company_id'],
                'entry_date' => $data['date'] ?? now()->toDateString(),
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => $data['reference_id'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => 'draft',
            ]);
            foreach ($lines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $line['account_id'],
                    'debit' => $line['debit'] ?? 0,
                    'credit' => $line['credit'] ?? 0,
                    'description' => $line['description'] ?? null,
                ]);
            }
            return $journalEntry->load('lines');
        });
    }

    public function post(string $journalEntryId)
    {
        return DB::transaction(function () use ($journalEntryId) {
            $journalEntry = JournalEntry::with('lines')->findOrFail($journalEntryId);
            if ($journalEntry->status !== 'draft') {
                throw new \Exception('Only draft journal entries can be posted');
            }
            if (!$this->validateBalance($journalEntry->lines->toArray())) {
                throw new \Exception('Journal entry is not balanced');
            }
            $journalEntry->update(['status' => 'posted']);
            return $journalEntry;
        });
    }

    public function createFromInvoice(string $invoiceId, string $type)
    {
        return DB::transaction(function () use ($invoiceId, $type) {
            $invoice = Invoice::with('items')->findOrFail($invoiceId);
            $companyId = $invoice->company_id;
            if ($type === 'post') {
                $arAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '1200')->first();
                $revenueAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '4000')->first();
                $taxAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '2300')->first();
                $lines = [
                    ['account_id' => $arAccount->id, 'debit' => $invoice->total, 'credit' => 0],
                    ['account_id' => $revenueAccount->id, 'debit' => 0, 'credit' => $invoice->subtotal - $invoice->discount],
                    ['account_id' => $taxAccount->id, 'debit' => 0, 'credit' => $invoice->tax],
                ];
                return $this->create([
                    'company_id' => $companyId,
                    'date' => $invoice->invoice_date,
                    'reference_type' => 'invoice',
                    'reference_id' => $invoiceId,
                    'description' => "Invoice {$invoice->invoice_number}",
                    'lines' => $lines,
                ]);
            }
            return null;
        });
    }

    public function createFromPayment(string $paymentId)
    {
        return DB::transaction(function () use ($paymentId) {
            $payment = Payment::findOrFail($paymentId);
            $companyId = $payment->company_id;
            $bankAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '1100')->first();
            $arAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '1200')->first();
            $lines = [
                ['account_id' => $bankAccount->id, 'debit' => $payment->amount, 'credit' => 0],
                ['account_id' => $arAccount->id, 'debit' => 0, 'credit' => $payment->amount],
            ];
            return $this->create([
                'company_id' => $companyId,
                'date' => $payment->payment_date,
                'reference_type' => 'payment',
                'reference_id' => $paymentId,
                'description' => "Payment for invoice",
                'lines' => $lines,
            ]);
        });
    }

    public function createFromPayroll(string $payrollRunId)
    {
        return DB::transaction(function () use ($payrollRunId) {
            $payrollRun = PayrollRun::with('entries')->findOrFail($payrollRunId);
            $companyId = $payrollRun->company_id;
            $salaryExpenseAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '5000')->first();
            $salaryPayableAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '2100')->first();
            $totalSalary = $payrollRun->entries->sum('net_pay');
            $lines = [
                ['account_id' => $salaryExpenseAccount->id, 'debit' => $totalSalary, 'credit' => 0],
                ['account_id' => $salaryPayableAccount->id, 'debit' => 0, 'credit' => $totalSalary],
            ];
            return $this->create([
                'company_id' => $companyId,
                'date' => $payrollRun->end_date,
                'reference_type' => 'payroll',
                'reference_id' => $payrollRunId,
                'description' => "Payroll Run {$payrollRun->start_date} to {$payrollRun->end_date}",
                'lines' => $lines,
            ]);
        });
    }

    public function createFromBill(string $billId)
    {
        return DB::transaction(function () use ($billId) {
            $bill = Bill::findOrFail($billId);
            $companyId = $bill->company_id;
            $expenseAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '5000')->first();
            $apAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '2100')->first();
            $lines = [
                ['account_id' => $expenseAccount->id, 'debit' => $bill->total, 'credit' => 0],
                ['account_id' => $apAccount->id, 'debit' => 0, 'credit' => $bill->total],
            ];
            return $this->create([
                'company_id' => $companyId,
                'date' => $bill->bill_date,
                'reference_type' => 'bill',
                'reference_id' => $billId,
                'description' => "Bill {$bill->bill_number}",
                'lines' => $lines,
            ]);
        });
    }

    public function createFromExpense(string $expenseId)
    {
        return DB::transaction(function () use ($expenseId) {
            $expense = Expense::findOrFail($expenseId);
            $companyId = $expense->company_id;
            $expenseAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '5000')->first();
            $bankAccount = ChartOfAccount::where('company_id', $companyId)->where('code', '1100')->first();
            $lines = [
                ['account_id' => $expenseAccount->id, 'debit' => $expense->amount, 'credit' => 0],
                ['account_id' => $bankAccount->id, 'debit' => 0, 'credit' => $expense->amount],
            ];
            return $this->create([
                'company_id' => $companyId,
                'date' => $expense->expense_date,
                'reference_type' => 'expense',
                'reference_id' => $expenseId,
                'description' => $expense->description,
                'lines' => $lines,
            ]);
        });
    }

    public function getTrialBalance(string $companyId, ?string $startDate = null, ?string $endDate = null)
    {
        $query = JournalEntry::where('company_id', $companyId)->where('status', 'posted')->with('lines.account');
        if ($startDate) {
            $query->where('entry_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('entry_date', '<=', $endDate);
        }
        $entries = $query->get();
        $balances = [];
        foreach ($entries as $entry) {
            foreach ($entry->lines as $line) {
                $accountId = $line->account_id;
                if (!isset($balances[$accountId])) {
                    $balances[$accountId] = [
                        'account_code' => $line->account->code,
                        'account_name' => $line->account->name,
                        'debit' => 0,
                        'credit' => 0,
                    ];
                }
                $balances[$accountId]['debit'] += $line->debit;
                $balances[$accountId]['credit'] += $line->credit;
            }
        }
        return array_values($balances);
    }

    public function getProfitAndLoss(string $companyId, ?string $startDate = null, ?string $endDate = null)
    {
        $trialBalance = $this->getTrialBalance($companyId, $startDate, $endDate);
        $revenue = [];
        $expenses = [];
        foreach ($trialBalance as $item) {
            if (strpos($item['account_code'], '4') === 0) {
                $revenue[] = $item;
            } elseif (strpos($item['account_code'], '5') === 0 || strpos($item['account_code'], '6') === 0) {
                $expenses[] = $item;
            }
        }
        $totalRevenue = collect($revenue)->sum(function ($item) {
            return $item['credit'] - $item['debit'];
        });
        $totalExpenses = collect($expenses)->sum(function ($item) {
            return $item['debit'] - $item['credit'];
        });
        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit' => $totalRevenue - $totalExpenses,
        ];
    }

    public function getBalanceSheet(string $companyId, ?string $date = null)
    {
        $query = JournalEntry::where('company_id', $companyId)->where('status', 'posted')->with('lines.account');
        if ($date) {
            $query->where('entry_date', '<=', $date);
        }
        $entries = $query->get();
        $assets = [];
        $liabilities = [];
        $equity = [];
        foreach ($entries as $entry) {
            foreach ($entry->lines as $line) {
                $code = $line->account->code;
                $balance = $line->debit - $line->credit;
                if (strpos($code, '1') === 0) {
                    $assets[] = ['account' => $line->account->name, 'balance' => $balance];
                } elseif (strpos($code, '2') === 0) {
                    $liabilities[] = ['account' => $line->account->name, 'balance' => $balance];
                } elseif (strpos($code, '3') === 0) {
                    $equity[] = ['account' => $line->account->name, 'balance' => $balance];
                }
            }
        }
        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
        ];
    }

    public function getCashFlow(string $companyId, ?string $startDate = null, ?string $endDate = null)
    {
        $query = JournalEntry::where('company_id', $companyId)
            ->where('status', 'posted')
            ->whereHas('lines.account', function ($q) {
                $q->where('code', 'like', '1100%');
            })
            ->with('lines.account');
        if ($startDate) {
            $query->where('entry_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('entry_date', '<=', $endDate);
        }
        $entries = $query->get();
        $cashFlow = [];
        foreach ($entries as $entry) {
            foreach ($entry->lines as $line) {
                if (strpos($line->account->code, '1100') === 0) {
                    $cashFlow[] = [
                        'date' => $entry->entry_date,
                        'description' => $entry->description,
                        'debit' => $line->debit,
                        'credit' => $line->credit,
                        'net' => $line->debit - $line->credit,
                    ];
                }
            }
        }
        return $cashFlow;
    }

    public function validateBalance(array $lines)
    {
        $totalDebit = collect($lines)->sum('debit');
        $totalCredit = collect($lines)->sum('credit');
        return abs($totalDebit - $totalCredit) < 0.01;
    }
}
