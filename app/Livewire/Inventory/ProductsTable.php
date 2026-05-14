<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class ProductsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $sku = '';
    public $name = '';
    public $description = '';
    public $unitOfMeasure = 'pcs';
    public $purchasePrice = 0;
    public $sellingPrice = 0;
    public $costMethod = 'fifo';
    public $reorderLevel = 0;
    public $reorderQuantity = 0;
    public $barcode = '';
    public $hasBatchTracking = false;
    public $hasExpiryTracking = false;
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'sku' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unitOfMeasure' => 'required|string|max:20',
            'purchasePrice' => 'required|numeric|min:0',
            'sellingPrice' => 'required|numeric|min:0',
            'costMethod' => 'required|in:fifo,lifo,weighted_average',
            'reorderLevel' => 'required|integer|min:0',
            'reorderQuantity' => 'required|integer|min:0',
            'barcode' => 'nullable|string|max:100',
            'hasBatchTracking' => 'nullable|boolean',
            'hasExpiryTracking' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,discontinued',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $product = Product::find($id);
        if ($product) {
            $this->editId = $product->id;
            $this->sku = $product->sku ?? '';
            $this->name = $product->name ?? '';
            $this->description = $product->description ?? '';
            $this->unitOfMeasure = $product->unit_of_measure ?? 'pcs';
            $this->purchasePrice = $product->purchase_price ?? 0;
            $this->sellingPrice = $product->selling_price ?? 0;
            $this->costMethod = $product->cost_method ?? 'fifo';
            $this->reorderLevel = $product->reorder_level ?? 0;
            $this->reorderQuantity = $product->reorder_quantity ?? 0;
            $this->barcode = $product->barcode ?? '';
            $this->hasBatchTracking = $product->has_batch_tracking ?? false;
            $this->hasExpiryTracking = $product->has_expiry_tracking ?? false;
            $this->status = $product->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'sku' => $this->sku,
            'name' => $this->name,
            'description' => $this->description,
            'unit_of_measure' => $this->unitOfMeasure,
            'purchase_price' => $this->purchasePrice,
            'selling_price' => $this->sellingPrice,
            'cost_method' => $this->costMethod,
            'reorder_level' => $this->reorderLevel,
            'reorder_quantity' => $this->reorderQuantity,
            'barcode' => $this->barcode,
            'has_batch_tracking' => $this->hasBatchTracking,
            'has_expiry_tracking' => $this->hasExpiryTracking,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Product::find($this->editId)->update($data);
            session()->flash('success', 'Product updated successfully');
        } else {
            Product::create($data);
            session()->flash('success', 'Product created successfully');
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
            Product::find($this->deleteId)->delete();
            session()->flash('success', 'Product deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->sku = '';
        $this->name = '';
        $this->description = '';
        $this->unitOfMeasure = 'pcs';
        $this->purchasePrice = 0;
        $this->sellingPrice = 0;
        $this->costMethod = 'fifo';
        $this->reorderLevel = 0;
        $this->reorderQuantity = 0;
        $this->barcode = '';
        $this->hasBatchTracking = false;
        $this->hasExpiryTracking = false;
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Product::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('sku', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $products = $query->latest()->paginate(20);
        return view('livewire.inventory.products-table', ['products' => $products]);
    }
}
