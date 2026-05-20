<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use App\Models\Product;

class StockLevels extends Component
{
    public $search = '';
    public $locationFilter = '';
    public $lowStockOnly = false;

    public function render()
    {
        $query = Product::with('category')
            ->where('company_id', session('active_company_id'))
            ->select('id', 'name', 'sku', 'current_stock', 'reorder_level', 'location', 'category_id');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('sku', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->locationFilter) {
            $query->where('location', $this->locationFilter);
        }

        if ($this->lowStockOnly) {
            $query->whereColumn('current_stock', '<=', 'reorder_level');
        }

        $products = $query->orderBy('name')->get();

        $locations = Product::where('company_id', session('active_company_id'))
            ->distinct()
            ->pluck('location')
            ->filter()
            ->values();

        $lowStockCount = Product::where('company_id', session('active_company_id'))
            ->whereColumn('current_stock', '<=', 'reorder_level')
            ->count();

        return view('livewire.inventory.stock-levels', [
            'products' => $products,
            'locations' => $locations,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
