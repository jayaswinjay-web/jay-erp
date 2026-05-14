<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Bill;
use App\Models\Expense;

class FinancialReports extends Component
{
    public $startDate;
    public $endDate;

    public function mount()
    {
        $this->startDate = now()->startOfYear()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function render()
    {
        $companyId = session('active_company_id');

        $totalRevenue = Invoice::where('company_id', $companyId)
            ->whereBetween('invoice_date', [$this->startDate, $this->endDate])
            ->sum('total');

        $totalPayments = Payment::where('company_id', $companyId)
            ->whereBetween('payment_date', [$this->startDate, $this->endDate])
            ->sum('amount');

        $totalExpenses = Expense::where('company_id', $companyId)
            ->whereBetween('expense_date', [$this->startDate, $this->endDate])
            ->sum('amount');

        $totalBills = Bill::where('company_id', $companyId)
            ->whereBetween('bill_date', [$this->startDate, $this->endDate])
            ->sum('total');

        $netProfit = $totalRevenue - $totalExpenses;

        $outstandingReceivables = Invoice::where('company_id', $companyId)
            ->where('status', '!=', 'paid')
            ->sum('total')
            - Invoice::where('company_id', $companyId)
                ->where('status', '!=', 'paid')
                ->sum('paid_amount');

        $outstandingPayables = Bill::where('company_id', $companyId)
            ->where('status', '!=', 'paid')
            ->sum('total');

        return view('livewire.finance.financial-reports', compact(
            'totalRevenue',
            'totalPayments',
            'totalExpenses',
            'totalBills',
            'netProfit',
            'outstandingReceivables',
            'outstandingPayables'
        ));
    }
}
