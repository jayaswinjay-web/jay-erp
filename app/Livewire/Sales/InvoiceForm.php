<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Support\Str;

class InvoiceForm extends Component
{
    public $invoiceId = null;
    public $customerId;
    public $invoiceNumber;
    public $invoiceDate;
    public $dueDate;
    public $lineItems = [];
    public $taxRate = 10;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $notes = '';
    public $terms = '';
    public $status = 'draft';

    protected $rules = [
        'customerId' => 'required|exists:customers,id',
        'invoiceNumber' => 'required|string|max:50',
        'invoiceDate' => 'required|date',
        'dueDate' => 'required|date|after_or_equal:invoiceDate',
        'lineItems' => 'required|array|min:1',
        'lineItems.*.product_name' => 'required|string',
        'lineItems.*.quantity' => 'required|numeric|min:1',
        'lineItems.*.unit_price' => 'required|numeric|min:0',
        'taxRate' => 'required|numeric|min:0|max:100',
        'discountValue' => 'required|numeric|min:0',
    ];

    public function mount($invoiceId = null)
    {
        $this->invoiceDate = now()->format('Y-m-d');
        $this->dueDate = now()->addDays(30)->format('Y-m-d');

        if ($invoiceId) {
            $this->invoiceId = $invoiceId;
            $invoice = Invoice::where('id', $invoiceId)->where('company_id', session('active_company_id'))->with('items')->first();
            if ($invoice) {
                $this->customerId = $invoice->customer_id;
                $this->invoiceNumber = $invoice->invoice_number;
                $this->invoiceDate = $invoice->invoice_date?->format('Y-m-d');
                $this->dueDate = $invoice->due_date?->format('Y-m-d');
                $this->taxRate = 10;
                $this->discountType = $invoice->discount_type ?? 'percentage';
                $this->discountValue = $invoice->discount_value ?? 0;
                $this->notes = $invoice->notes ?? '';
                $this->terms = $invoice->terms ?? '';
                $this->status = $invoice->status;
                $this->lineItems = $invoice->items->map(fn($item) => [
                    'product_name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                ])->toArray();
            }
        }

        if (empty($this->lineItems)) {
            $this->addLineItem();
        }
    }

    public function addLineItem()
    {
        $this->lineItems[] = ['product_name' => '', 'quantity' => 1, 'unit_price' => 0];
    }

    public function removeLineItem($index)
    {
        if (count($this->lineItems) > 1) {
            unset($this->lineItems[$index]);
            $this->lineItems = array_values($this->lineItems);
        }
    }

    public function getSubtotalProperty()
    {
        return collect($this->lineItems)->sum(fn($item) => $item['quantity'] * $item['unit_price']);
    }

    public function getDiscountAmountProperty()
    {
        if ($this->discountType === 'percentage') {
            return $this->subtotal * ($this->discountValue / 100);
        }
        return $this->discountValue;
    }

    public function getTaxAmountProperty()
    {
        return ($this->subtotal - $this->discountAmount) * ($this->taxRate / 100);
    }

    public function getTotalProperty()
    {
        return $this->subtotal - $this->discountAmount + $this->taxAmount;
    }

    public function save()
    {
        $this->validate();
        $subtotal = $this->subtotal;
        $discountAmount = $this->discountAmount;
        $taxAmount = $this->taxAmount;
        $total = $this->total;

        $data = [
            'company_id' => session('active_company_id'),
            'customer_id' => $this->customerId,
            'invoice_number' => $this->invoiceNumber,
            'invoice_date' => $this->invoiceDate,
            'due_date' => $this->dueDate,
            'status' => $this->status,
            'subtotal' => $subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'paid_amount' => 0,
            'balance_due' => $total,
            'notes' => $this->notes,
            'terms' => $this->terms,
            'updated_by' => auth()->id(),
        ];

        if ($this->invoiceId) {
            Invoice::where('id', $this->invoiceId)->where('company_id', session('active_company_id'))->update($data);
            $invoice = Invoice::find($this->invoiceId);
            $invoice->items()->delete();
        } else {
            $data['id'] = (string)Str::ulid();
            $data['created_by'] = auth()->id();
            $invoice = Invoice::create($data);
        }

        foreach ($this->lineItems as $item) {
            $invoice->items()->create([
                'id' => (string)Str::ulid(),
                'company_id' => session('active_company_id'),
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        session()->flash('success', $this->invoiceId ? 'Invoice updated successfully' : 'Invoice created successfully');
        $this->dispatch('invoice-saved');
    }

    public function render()
    {
        $customers = Customer::where('company_id', session('active_company_id'))
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get(['id', 'company_name']);
        return view('livewire.sales.invoice-form', ['customers' => $customers]);
    }
}
