<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\BankTransaction;

class BankReconciliation extends Component
{
    use WithPagination;

    public $search = '';
    public $bankAccountFilter = '';
    public $reconciledFilter = '';
    public $showForm = false;
    public $editId = null;
    public $bankAccountId;
    public $reference;
    public $amount;
    public $type = 'credit';
    public $transactionDate;
    public $description;
    public $isReconciled = false;
    public $error;

    protected function rules()
    {
        return [
            'bankAccountId' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric',
            'reference' => 'required|string|max:100',
            'transactionDate' => 'required|date',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->transactionDate = now()->format('Y-m-d');
    }

    public function openEdit($id)
    {
        $t = BankTransaction::findOrFail($id);
        $this->editId = $id;
        $this->bankAccountId = $t->bank_account_id;
        $this->reference = $t->reference;
        $this->amount = $t->amount;
        $this->type = $t->type;
        $this->transactionDate = $t->transaction_date?->format('Y-m-d');
        $this->description = $t->description;
        $this->isReconciled = $t->is_reconciled;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->bankAccountId = null;
        $this->reference = null;
        $this->amount = null;
        $this->type = 'credit';
        $this->transactionDate = now()->format('Y-m-d');
        $this->description = null;
        $this->isReconciled = false;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'company_id' => session('active_company_id'),
                'bank_account_id' => $this->bankAccountId,
                'reference' => $this->reference,
                'amount' => $this->amount,
                'type' => $this->type,
                'transaction_date' => $this->transactionDate,
                'description' => $this->description,
                'is_reconciled' => $this->isReconciled,
            ];
            if ($this->editId) {
                BankTransaction::where('id', $this->editId)
                    ->where('company_id', session('active_company_id'))
                    ->update($data);
            } else {
                BankTransaction::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::ulid(),
                ]));
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function toggleReconcile($id)
    {
        $t = BankTransaction::where('id', $id)
            ->where('company_id', session('active_company_id'))
            ->firstOrFail();
        $t->is_reconciled = !$t->is_reconciled;
        $t->save();
    }

    public function delete($id)
    {
        BankTransaction::where('id', $id)
            ->where('company_id', session('active_company_id'))
            ->firstOrFail()
            ->delete();
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = BankTransaction::with('bankAccount')
            ->where('company_id', $companyId);
        if ($this->search) {
            $query->where(function($q) {
                $q->where('reference', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->bankAccountFilter) {
            $query->where('bank_account_id', $this->bankAccountFilter);
        }
        if ($this->reconciledFilter === 'reconciled') {
            $query->where('is_reconciled', true);
        }
        if ($this->reconciledFilter === 'unreconciled') {
            $query->where('is_reconciled', false);
        }
        $transactions = $query->latest('transaction_date')->paginate(20);

        $totalCredits = BankTransaction::where('company_id', $companyId)->where('type', 'credit')->sum('amount');
        $totalDebits = BankTransaction::where('company_id', $companyId)->where('type', 'debit')->sum('amount');
        $reconciledCount = BankTransaction::where('company_id', $companyId)->where('is_reconciled', true)->count();

        return view('livewire.finance.bank-reconciliation', compact('transactions', 'totalCredits', 'totalDebits', 'reconciledCount'));
    }
}
