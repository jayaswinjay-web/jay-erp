<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Quote;
use App\Models\Customer;

class QuotesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $customerId = '';
    public $quoteNumber = '';
    public $quoteDate = '';
    public $validUntil = '';
    public $status = 'draft';
    public $subtotal = 0;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $taxAmount = 0;
    public $total = 0;
    public $notes = '';
    public $terms = '';
    public $customers = [];
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'customerId' => 'required|exists:customers,id',
            'quoteNumber' => 'required|string|max:50',
            'quoteDate' => 'required|date',
            'validUntil' => 'required|date|after_or_equal:quoteDate',
            'status' => 'required|in:draft,sent,accepted,rejected,expired',
            'subtotal' => 'required|numeric|min:0',
            'discountType' => 'required|in:percentage,fixed',
            'discountValue' => 'required|numeric|min:0',
            'taxAmount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->customers = Customer::where('company_id', session('active_company_id'))->where('status', 'active')->orderBy('company_name')->get(['id', 'company_name']);
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $quote = Quote::find($id);
        if ($quote) {
            $this->editId = $quote->id;
            $this->customerId = $quote->customer_id;
            $this->quoteNumber = $quote->quote_number;
            $this->quoteDate = $quote->quote_date ? $quote->quote_date->format('Y-m-d') : '';
            $this->validUntil = $quote->valid_until ? $quote->valid_until->format('Y-m-d') : '';
            $this->status = $quote->status;
            $this->subtotal = $quote->subtotal;
            $this->discountType = $quote->discount_type;
            $this->discountValue = $quote->discount_value;
            $this->taxAmount = $quote->tax_amount;
            $this->total = $quote->total;
            $this->notes = $quote->notes ?? '';
            $this->terms = $quote->terms ?? '';
            $this->customers = Customer::where('company_id', session('active_company_id'))->orderBy('company_name')->get(['id', 'company_name']);
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'customer_id' => $this->customerId,
            'quote_number' => $this->quoteNumber,
            'quote_date' => $this->quoteDate,
            'valid_until' => $this->validUntil,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
            'notes' => $this->notes,
            'terms' => $this->terms,
        ];
        if ($this->editId) {
            Quote::find($this->editId)->update($data);
            session()->flash('success', 'Quote updated successfully');
        } else {
            Quote::create($data);
            session()->flash('success', 'Quote created successfully');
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
            Quote::find($this->deleteId)->delete();
            session()->flash('success', 'Quote deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->customerId = '';
        $this->quoteNumber = '';
        $this->quoteDate = '';
        $this->validUntil = '';
        $this->status = 'draft';
        $this->subtotal = 0;
        $this->discountType = 'percentage';
        $this->discountValue = 0;
        $this->taxAmount = 0;
        $this->total = 0;
        $this->notes = '';
        $this->terms = '';
        $this->customers = [];
        $this->showForm = false;
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = Quote::query()->with('customer');
        if ($companyId) $query->where('company_id', $companyId);
        if ($this->search) $query->where('quote_number', 'like', '%'.$this->search.'%');
        if ($this->statusFilter) $query->where('status', $this->statusFilter);
        $quotes = $query->latest('quote_date')->paginate(20);
        return view('livewire.sales.quotes-table', ['quotes' => $quotes]);
    }
}
