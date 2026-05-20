<?php

namespace App\Livewire\Purchase;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Bill;
use App\Models\Vendor;

class BillsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $vendorId = '';
    public $billNumber = '';
    public $billDate = '';
    public $dueDate = '';
    public $status = 'draft';
    public $subtotal = 0;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $taxAmount = 0;
    public $total = 0;
    public $notes = '';
    public $vendors = [];
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'vendorId' => 'required|exists:vendors,id',
            'billNumber' => 'required|string|max:50',
            'billDate' => 'required|date',
            'dueDate' => 'required|date|after_or_equal:billDate',
            'status' => 'required|in:draft,pending_approval,approved,paid,overdue',
            'subtotal' => 'required|numeric|min:0',
            'discountType' => 'required|in:percentage,fixed',
            'discountValue' => 'required|numeric|min:0',
            'taxAmount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->vendors = Vendor::where('company_id', session('active_company_id'))->where('status', 'active')->orderBy('company_name')->get(['id', 'company_name']);
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $bill = Bill::find($id);
        if ($bill) {
            $this->editId = $bill->id;
            $this->vendorId = $bill->vendor_id;
            $this->billNumber = $bill->bill_number;
            $this->billDate = $bill->bill_date ? $bill->bill_date->format('Y-m-d') : '';
            $this->dueDate = $bill->due_date ? $bill->due_date->format('Y-m-d') : '';
            $this->status = $bill->status;
            $this->subtotal = $bill->subtotal;
            $this->discountType = $bill->discount_type;
            $this->discountValue = $bill->discount_value;
            $this->taxAmount = $bill->tax_amount;
            $this->total = $bill->total;
            $this->notes = $bill->notes ?? '';
            $this->vendors = Vendor::where('company_id', session('active_company_id'))->orderBy('company_name')->get(['id', 'company_name']);
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'vendor_id' => $this->vendorId,
            'bill_number' => $this->billNumber,
            'bill_date' => $this->billDate,
            'due_date' => $this->dueDate,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
            'balance_due' => $this->total,
            'notes' => $this->notes,
        ];
        if ($this->editId) {
            Bill::find($this->editId)->update($data);
            session()->flash('success', 'Bill updated successfully');
        } else {
            Bill::create($data);
            session()->flash('success', 'Bill created successfully');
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
            Bill::find($this->deleteId)->delete();
            session()->flash('success', 'Bill deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->vendorId = '';
        $this->billNumber = '';
        $this->billDate = '';
        $this->dueDate = '';
        $this->status = 'draft';
        $this->subtotal = 0;
        $this->discountType = 'percentage';
        $this->discountValue = 0;
        $this->taxAmount = 0;
        $this->total = 0;
        $this->notes = '';
        $this->vendors = [];
        $this->showForm = false;
    }

    public function render()
    {
        $query = Bill::query()->with('vendor');
        $companyId = session('active_company_id'); if ($companyId) $query->where('company_id', session('active_company_id'));
        if ($this->search) $query->where('bill_number', 'like', '%'.$this->search.'%');
        if ($this->statusFilter) $query->where('status', $this->statusFilter);
        $bills = $query->latest('bill_date')->paginate(20);
        return view('livewire.purchase.bills-table', ['bills' => $bills]);
    }
}
