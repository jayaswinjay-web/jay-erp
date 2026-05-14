<?php

namespace App\Livewire\Purchase;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PurchaseOrder;
use App\Models\Vendor;

class PurchaseOrdersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $vendorId = '';
    public $poNumber = '';
    public $poDate = '';
    public $expectedDeliveryDate = '';
    public $status = 'draft';
    public $subtotal = 0;
    public $discountType = 'percentage';
    public $discountValue = 0;
    public $taxAmount = 0;
    public $total = 0;
    public $notes = '';
    public $terms = '';
    public $vendors = [];
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'vendorId' => 'required|exists:vendors,id',
            'poNumber' => 'required|string|max:50',
            'poDate' => 'required|date',
            'expectedDeliveryDate' => 'nullable|date|after_or_equal:poDate',
            'status' => 'required|in:draft,sent,received,cancelled',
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
        $this->vendors = Vendor::where('company_id', session('active_company_id'))->where('status', 'active')->orderBy('company_name')->get(['id', 'company_name']);
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $order = PurchaseOrder::find($id);
        if ($order) {
            $this->editId = $order->id;
            $this->vendorId = $order->vendor_id;
            $this->poNumber = $order->po_number;
            $this->poDate = $order->po_date ? $order->po_date->format('Y-m-d') : '';
            $this->expectedDeliveryDate = $order->expected_delivery_date ? $order->expected_delivery_date->format('Y-m-d') : '';
            $this->status = $order->status;
            $this->subtotal = $order->subtotal;
            $this->discountType = $order->discount_type;
            $this->discountValue = $order->discount_value;
            $this->taxAmount = $order->tax_amount;
            $this->total = $order->total;
            $this->notes = $order->notes ?? '';
            $this->terms = $order->terms ?? '';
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
            'po_number' => $this->poNumber,
            'po_date' => $this->poDate,
            'expected_delivery_date' => $this->expectedDeliveryDate ?: null,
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
            PurchaseOrder::find($this->editId)->update($data);
            session()->flash('success', 'Purchase Order updated successfully');
        } else {
            PurchaseOrder::create($data);
            session()->flash('success', 'Purchase Order created successfully');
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
            PurchaseOrder::find($this->deleteId)->delete();
            session()->flash('success', 'Purchase Order deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->vendorId = '';
        $this->poNumber = '';
        $this->poDate = '';
        $this->expectedDeliveryDate = '';
        $this->status = 'draft';
        $this->subtotal = 0;
        $this->discountType = 'percentage';
        $this->discountValue = 0;
        $this->taxAmount = 0;
        $this->total = 0;
        $this->notes = '';
        $this->terms = '';
        $this->showForm = false;
    }

    public function render()
    {
        $query = PurchaseOrder::query()->with('vendor');
        $companyId = session('active_company_id'); if ($companyId) $query->where('company_id', session('active_company_id'));
        if ($this->search) $query->where('po_number', 'like', '%'.$this->search.'%');
        if ($this->statusFilter) $query->where('status', $this->statusFilter);
        $orders = $query->latest('po_date')->paginate(20);
        return view('livewire.purchase.purchase-orders-table', ['orders' => $orders]);
    }
}
