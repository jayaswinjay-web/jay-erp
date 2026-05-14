<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\BankAccount;

class BankAccountsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $bankName = '';
    public $accountNumber = '';
    public $accountType = 'checking';
    public $currency = 'USD';
    public $balance = 0;
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'bankName' => 'required|string|max:255',
            'accountNumber' => 'required|string|max:50',
            'accountType' => 'required|in:checking,savings',
            'currency' => 'required|string|max:10',
            'balance' => 'nullable|numeric',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $account = BankAccount::find($id);
        if ($account) {
            $this->editId = $account->id;
            $this->name = $account->name ?? '';
            $this->bankName = $account->bank_name ?? '';
            $this->accountNumber = $account->account_number ?? '';
            $this->accountType = $account->account_type ?? 'checking';
            $this->currency = $account->currency ?? 'USD';
            $this->balance = $account->balance ?? 0;
            $this->status = $account->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'bank_name' => $this->bankName,
            'account_number' => $this->accountNumber,
            'account_type' => $this->accountType,
            'currency' => $this->currency,
            'balance' => $this->balance,
            'status' => $this->status,
        ];
        if ($this->editId) {
            BankAccount::find($this->editId)->update($data);
            session()->flash('success', 'Bank Account updated successfully');
        } else {
            BankAccount::create($data);
            session()->flash('success', 'Bank Account created successfully');
        }
        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            BankAccount::find($this->deleteId)->delete();
            session()->flash('success', 'Bank Account deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->bankName = '';
        $this->accountNumber = '';
        $this->accountType = 'checking';
        $this->currency = 'USD';
        $this->balance = 0;
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = BankAccount::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('bank_name', 'like', '%'.$this->search.'%')
                  ->orWhere('account_number', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $accounts = $query->latest()->paginate(20);
        return view('livewire.finance.bank-accounts-table', ['accounts' => $accounts]);
    }
}
