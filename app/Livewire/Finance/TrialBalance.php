<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;

class TrialBalance extends Component
{
    public $asOfDate;
    public $accounts = [];

    public function mount()
    {
        $this->asOfDate = now()->format('Y-m-d');
        $this->loadTrialBalance();
    }

    public function loadTrialBalance()
    {
        $companyId = session('active_company_id');
        $accounts = ChartOfAccount::where('company_id', $companyId)->orderBy('code')->get();

        $this->accounts = $accounts->map(function($account) {
            $debits = JournalEntry::where('account_id', $account->id)
                ->where('entry_date', '<=', $this->asOfDate)
                ->where('type', 'debit')
                ->sum('amount');

            $credits = JournalEntry::where('account_id', $account->id)
                ->where('entry_date', '<=', $this->asOfDate)
                ->where('type', 'credit')
                ->sum('amount');

            return [
                'id' => $account->id,
                'code' => $account->code,
                'name' => $account->name,
                'type' => $account->type,
                'debit' => $debits,
                'credit' => $credits,
            ];
        });
    }

    public function refresh()
    {
        $this->loadTrialBalance();
    }

    public function getTotalDebitProperty()
    {
        return collect($this->accounts)->sum('debit');
    }

    public function getTotalCreditProperty()
    {
        return collect($this->accounts)->sum('credit');
    }

    public function render()
    {
        return view('livewire.finance.trial-balance');
    }
}
