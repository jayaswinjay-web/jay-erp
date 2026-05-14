<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice;
use App\Models\Customer;

class InvoicesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $customerId = '';
    public $invoiceNumber = '';
    public $invoiceDate = '';
    public $dueDate = '';
    public $status = 'draft';
    public $subtotal = 0;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $taxAmount = 0;
    public $total = 0;
    public $notes = '';
    public $terms = '';
    public $recurring = false;
    public $deleteId = null;
    public $showDeleteConfirm = false;
    public $customers = [];

    protected function rules()
    {
        return [
            'customerId' => 'required|exists:customers,id',
            'invoiceNumber' => 'required|string|max:50',
            'invoiceDate' => 'required|date',
            'dueDate' => 'required|date|after_or_equal:invoiceDate',
            'status' => 'required|in:draft,sent,partially_paid,paid,overdue,void,refunded',
            'subtotal' => 'required|numeric|min:0',
            'discountType' => 'required|in:percentage,fixed',
            'discountValue' => 'required|numeric|min:0',
            'taxAmount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
            'recurring' => 'nullable|boolean',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->customers = Customer::where('company_id', session('active_company_id'))
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get(['id', 'company_name']);
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $invoice = Invoice::find($id);
        if ($invoice) {
            $this->editId = $invoice->id;
            $this->customerId = $invoice->customer_id ?? '';
            $this->invoiceNumber = $invoice->invoice_number ?? '';
            $this->invoiceDate = $invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') : '';
            $this->dueDate = $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '';
            $this->status = $invoice->status ?? 'draft';
            $this->subtotal = $invoice->subtotal ?? 0;
            $this->discountType = $invoice->discount_type ?? 'percentage';
            $this->discountValue = $invoice->discount_value ?? 0;
            $this->taxAmount = $invoice->tax_amount ?? 0;
            $this->total = $invoice->total ?? 0;
            $this->notes = $invoice->notes ?? '';
            $this->terms = $invoice->terms ?? '';
            $this->recurring = $invoice->recurring ?? false;
            $this->customers = Customer::where('company_id', session('active_company_id'))
                ->orderBy('company_name')
                ->get(['id', 'company_name']);
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $total = $this->subtotal - $this->discountValue + $this->taxAmount;
        $data = [
            'company_id' => session('active_company_id'),
            'customer_id' => $this->customerId,
            'invoice_number' => $this->invoiceNumber,
            'invoice_date' => $this->invoiceDate,
            'due_date' => $this->dueDate,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'tax_amount' => $this->taxAmount,
            'total' => $total,
            'notes' => $this->notes,
            'terms' => $this->terms,
            'recurring' => $this->recurring,
        ];
        if ($this->editId) {
            $invoice = Invoice::find($this->editId);
            $existingPaid = $invoice->paid_amount ?? 0;
            $data['balance_due'] = $total - $existingPaid;
            $invoice->update($data);
            session()->flash('success', 'Invoice updated successfully');
        } else {
            $data['balance_due'] = $total;
            $data['paid_amount'] = 0;
            Invoice::create($data);
            session()->flash('success', 'Invoice created successfully');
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
            Invoice::find($this->deleteId)->delete();
            session()->flash('success', 'Invoice deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->customerId = '';
        $this->invoiceNumber = '';
        $this->invoiceDate = '';
        $this->dueDate = '';
        $this->status = 'draft';
        $this->subtotal = 0;
        $this->discountType = 'percentage';
        $this->discountValue = 0;
        $this->taxAmount = 0;
        $this->total = 0;
        $this->notes = '';
        $this->terms = '';
        $this->recurring = false;
        $this->customers = [];
        $this->showForm = false;
    }

    public function render()
    {
        $query = Invoice::query()->with('customer');
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('invoice_number', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $invoices = $query->latest('invoice_date')->paginate(20);
        return view('livewire.sales.invoices-table', ['invoices' => $invoices]);
    }
}
