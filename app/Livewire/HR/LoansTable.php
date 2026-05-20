<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Loan;
use App\Models\Employee;

class LoansTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $employeeId = '';
    public $loanType = '';
    public $amount = 0;
    public $interestRate = 0;
    public $startDate = '';
    public $endDate = '';
    public $monthlyDeduction = 0;
    public $status = 'pending';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'employeeId' => 'required|exists:employees,id',
            'loanType' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'interestRate' => 'nullable|numeric|min:0|max:100',
            'startDate' => 'required|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'monthlyDeduction' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected,active,repaid',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->startDate = now()->format('Y-m-d');
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $loan = Loan::find($id);
        if ($loan) {
            $this->editId = $loan->id;
            $this->employeeId = $loan->employee_id ?? '';
            $this->loanType = $loan->loan_type ?? '';
            $this->amount = $loan->amount ?? 0;
            $this->interestRate = $loan->interest_rate ?? 0;
            $this->startDate = $loan->start_date ? $loan->start_date->format('Y-m-d') : '';
            $this->endDate = $loan->end_date ? $loan->end_date->format('Y-m-d') : '';
            $this->monthlyDeduction = $loan->monthly_deduction ?? 0;
            $this->status = $loan->status ?? 'pending';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'employee_id' => $this->employeeId,
            'loan_type' => $this->loanType,
            'amount' => $this->amount,
            'interest_rate' => $this->interestRate,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate ?: null,
            'monthly_deduction' => $this->monthlyDeduction,
            'status' => $this->status,
            'remaining_balance' => $this->amount,
        ];
        if ($this->editId) {
            Loan::find($this->editId)->update($data);
            session()->flash('success', 'Loan updated successfully');
        } else {
            Loan::create($data);
            session()->flash('success', 'Loan created successfully');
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
            Loan::find($this->deleteId)->delete();
            session()->flash('success', 'Loan deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function approve($id)
    {
        $loan = Loan::find($id);
        if ($loan) {
            $loan->status = 'approved';
            $loan->approved_by = auth()->id();
            $loan->approved_at = now();
            $loan->save();
        }
    }

    public function reject($id)
    {
        $loan = Loan::find($id);
        if ($loan) {
            $loan->status = 'rejected';
            $loan->save();
        }
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->employeeId = '';
        $this->loanType = '';
        $this->amount = 0;
        $this->interestRate = 0;
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = '';
        $this->monthlyDeduction = 0;
        $this->status = 'pending';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Loan::with('employee');
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('loan_type', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $loans = $query->latest()->paginate(20);
        $employees = Employee::where('company_id', $companyId)->get();
        return view('livewire.hr.loans-table', compact('loans', 'employees'));
    }
}
