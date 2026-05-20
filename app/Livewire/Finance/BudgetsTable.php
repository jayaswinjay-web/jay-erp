<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Budget;
use App\Models\ChartOfAccount;
use App\Models\Department;

class BudgetsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $showForm = false;
    public $editId = null;
    public $accountId = '';
    public $departmentId = '';
    public $fiscalYear;
    public $period = 1;
    public $budgetedAmount = 0;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'accountId' => 'nullable|exists:chart_of_accounts,id',
            'departmentId' => 'nullable|exists:departments,id',
            'fiscalYear' => 'required|integer|min:2020|max:2100',
            'period' => 'required|integer|min:1|max:12',
            'budgetedAmount' => 'required|numeric|min:0',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $budget = Budget::find($id);
        if ($budget) {
            $this->editId = $budget->id;
            $this->accountId = $budget->account_id ?? '';
            $this->departmentId = $budget->department_id ?? '';
            $this->fiscalYear = $budget->fiscal_year ?? date('Y');
            $this->period = $budget->period ?? 1;
            $this->budgetedAmount = $budget->budgeted_amount ?? 0;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'account_id' => $this->accountId ?: null,
            'department_id' => $this->departmentId ?: null,
            'fiscal_year' => $this->fiscalYear,
            'period' => $this->period,
            'budgeted_amount' => $this->budgetedAmount,
        ];
        if ($this->editId) {
            Budget::find($this->editId)->update($data);
            session()->flash('success', 'Budget updated successfully');
        } else {
            Budget::create($data);
            session()->flash('success', 'Budget created successfully');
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
            Budget::find($this->deleteId)->delete();
            session()->flash('success', 'Budget deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->accountId = '';
        $this->departmentId = '';
        $this->fiscalYear = date('Y');
        $this->period = 1;
        $this->budgetedAmount = 0;
        $this->showForm = false;
    }

    public function render()
    {
        $query = Budget::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where('fiscal_year', 'like', '%'.$this->search.'%');
        }
        $budgets = $query->with(['account', 'department'])->latest()->paginate(20);
        $accounts = ChartOfAccount::where('company_id', session('active_company_id') ?? '')->get();
        $departments = Department::where('company_id', session('active_company_id') ?? '')->get();
        return view('livewire.finance.budgets-table', ['budgets' => $budgets, 'accounts' => $accounts, 'departments' => $departments]);
    }
}
