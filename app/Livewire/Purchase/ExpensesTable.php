<?php

namespace App\Livewire\Purchase;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Expense;
use App\Models\Vendor;

class ExpensesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $category = '';
    public $vendorId = '';
    public $amount = 0;
    public $taxAmount = 0;
    public $expenseDate = '';
    public $paymentMethod = 'cash';
    public $referenceNumber = '';
    public $description = '';
    public $status = 'draft';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'category' => 'nullable|string|max:255',
            'vendorId' => 'nullable|exists:vendors,id',
            'amount' => 'required|numeric|min:0',
            'taxAmount' => 'nullable|numeric|min:0',
            'expenseDate' => 'required|date',
            'paymentMethod' => 'required|in:cash,bank,card,cheque,online,other',
            'referenceNumber' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,pending,approved,rejected,paid',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $expense = Expense::find($id);
        if ($expense) {
            $this->editId = $expense->id;
            $this->category = $expense->category ?? '';
            $this->vendorId = $expense->vendor_id ?? '';
            $this->amount = $expense->amount ?? 0;
            $this->taxAmount = $expense->tax_amount ?? 0;
            $this->expenseDate = $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '';
            $this->paymentMethod = $expense->payment_method ?? 'cash';
            $this->referenceNumber = $expense->reference_number ?? '';
            $this->description = $expense->description ?? '';
            $this->status = $expense->status ?? 'draft';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'category' => $this->category ?: null,
            'vendor_id' => $this->vendorId ?: null,
            'amount' => $this->amount,
            'tax_amount' => $this->taxAmount,
            'expense_date' => $this->expenseDate,
            'payment_method' => $this->paymentMethod,
            'reference_number' => $this->referenceNumber,
            'description' => $this->description,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Expense::find($this->editId)->update($data);
            session()->flash('success', 'Expense updated successfully');
        } else {
            Expense::create($data);
            session()->flash('success', 'Expense created successfully');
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
            Expense::find($this->deleteId)->delete();
            session()->flash('success', 'Expense deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->category = '';
        $this->vendorId = '';
        $this->amount = 0;
        $this->taxAmount = 0;
        $this->expenseDate = '';
        $this->paymentMethod = 'cash';
        $this->referenceNumber = '';
        $this->description = '';
        $this->status = 'draft';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Expense::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('category', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%')
                  ->orWhere('reference_number', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $vendors = Vendor::where('company_id', session('active_company_id') ?? '')->get();
        $expenses = $query->latest()->paginate(20);
        return view('livewire.purchase.expenses-table', ['expenses' => $expenses, 'vendors' => $vendors]);
    }
}
