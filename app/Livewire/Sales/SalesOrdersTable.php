<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SalesOrder;
use App\Models\Customer;

class SalesOrdersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $customerId = '';
    public $orderNumber = '';
    public $orderDate = '';
    public $expectedDeliveryDate = '';
    public $status = 'draft';
    public $subtotal = 0;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $taxAmount = 0;
    public $total = 0;
    public $shippingAmount = 0;
    public $notes = '';
    public $terms = '';
    public $customers = [];
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'customerId' => 'required|exists:customers,id',
            'orderNumber' => 'required|string|max:50',
            'orderDate' => 'required|date',
            'expectedDeliveryDate' => 'nullable|date|after_or_equal:orderDate',
            'status' => 'required|in:draft,confirmed,in_production,shipped,delivered,cancelled',
            'subtotal' => 'required|numeric|min:0',
            'discountType' => 'required|in:percentage,fixed',
            'discountValue' => 'required|numeric|min:0',
            'taxAmount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'shippingAmount' => 'nullable|numeric|min:0',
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
        $order = SalesOrder::find($id);
        if ($order) {
            $this->editId = $order->id;
            $this->customerId = $order->customer_id;
            $this->orderNumber = $order->order_number;
            $this->orderDate = $order->order_date ? $order->order_date->format('Y-m-d') : '';
            $this->expectedDeliveryDate = $order->expected_delivery_date ? $order->expected_delivery_date->format('Y-m-d') : '';
            $this->status = $order->status;
            $this->subtotal = $order->subtotal;
            $this->discountType = $order->discount_type;
            $this->discountValue = $order->discount_value;
            $this->taxAmount = $order->tax_amount;
            $this->total = $order->total;
            $this->shippingAmount = $order->shipping_amount ?? 0;
            $this->notes = $order->notes ?? '';
            $this->terms = $order->terms ?? '';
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
            'order_number' => $this->orderNumber,
            'order_date' => $this->orderDate,
            'expected_delivery_date' => $this->expectedDeliveryDate ?: null,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
            'shipping_amount' => $this->shippingAmount,
            'notes' => $this->notes,
            'terms' => $this->terms,
        ];
        if ($this->editId) {
            SalesOrder::find($this->editId)->update($data);
            session()->flash('success', 'Sales Order updated successfully');
        } else {
            SalesOrder::create($data);
            session()->flash('success', 'Sales Order created successfully');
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
            SalesOrder::find($this->deleteId)->delete();
            session()->flash('success', 'Sales Order deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->customerId = '';
        $this->orderNumber = '';
        $this->orderDate = '';
        $this->expectedDeliveryDate = '';
        $this->status = 'draft';
        $this->subtotal = 0;
        $this->discountType = 'percentage';
        $this->discountValue = 0;
        $this->taxAmount = 0;
        $this->total = 0;
        $this->shippingAmount = 0;
        $this->notes = '';
        $this->terms = '';
        $this->customers = [];
        $this->showForm = false;
    }

    public function render()
    {
        $query = SalesOrder::query()->with('customer');
        $companyId = session('active_company_id'); if ($companyId) $query->where('company_id', session('active_company_id'));
        if ($this->search) $query->where('order_number', 'like', '%'.$this->search.'%');
        if ($this->statusFilter) $query->where('status', $this->statusFilter);
        $orders = $query->latest('order_date')->paginate(20);
        return view('livewire.sales.sales-orders-table', ['orders' => $orders]);
    }
}
