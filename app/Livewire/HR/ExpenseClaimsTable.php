<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ExpenseClaim;
use App\Models\Employee;

class ExpenseClaimsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $employeeId = '';
    public $category = '';
    public $amount = 0;
    public $currency = 'USD';
    public $expenseDate = '';
    public $description = '';
    public $status = 'pending';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'employeeId' => 'required|exists:employees,id',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'expenseDate' => 'required|date',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:pending,approved,rejected,reimbursed',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->expenseDate = now()->format('Y-m-d');
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $claim = ExpenseClaim::find($id);
        if ($claim) {
            $this->editId = $claim->id;
            $this->employeeId = $claim->employee_id ?? '';
            $this->category = $claim->category ?? '';
            $this->amount = $claim->amount ?? 0;
            $this->currency = $claim->currency ?? 'USD';
            $this->expenseDate = $claim->expense_date ? $claim->expense_date->format('Y-m-d') : '';
            $this->description = $claim->description ?? '';
            $this->status = $claim->status ?? 'pending';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'employee_id' => $this->employeeId,
            'category' => $this->category,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'expense_date' => $this->expenseDate,
            'description' => $this->description,
            'status' => $this->status,
        ];
        if ($this->editId) {
            ExpenseClaim::find($this->editId)->update($data);
            session()->flash('success', 'Expense claim updated successfully');
        } else {
            ExpenseClaim::create($data);
            session()->flash('success', 'Expense claim created successfully');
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
            ExpenseClaim::find($this->deleteId)->delete();
            session()->flash('success', 'Expense claim deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function approve($id)
    {
        $claim = ExpenseClaim::find($id);
        if ($claim) {
            $claim->status = 'approved';
            $claim->approved_by = auth()->id();
            $claim->approved_at = now();
            $claim->save();
        }
    }

    public function reject($id)
    {
        $claim = ExpenseClaim::find($id);
        if ($claim) {
            $claim->status = 'rejected';
            $claim->save();
        }
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->employeeId = '';
        $this->category = '';
        $this->amount = 0;
        $this->currency = 'USD';
        $this->expenseDate = now()->format('Y-m-d');
        $this->description = '';
        $this->status = 'pending';
        $this->showForm = false;
    }

    public function render()
    {
        $query = ExpenseClaim::with('employee');
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $claims = $query->latest()->paginate(20);
        $employees = Employee::where('company_id', $companyId)->get();
        return view('livewire.hr.expense-claims-table', compact('claims', 'employees'));
    }
}
