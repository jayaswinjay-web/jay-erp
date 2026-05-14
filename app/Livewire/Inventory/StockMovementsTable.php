<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use Livewire\WithPagination;

class StockMovementsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public function render()
    {
        $companyId = session('active_company_id');
        $query = \App\Models\StockMovement::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('product_name', 'like', '%'.$this->search.'%')
                  ->orWhere('reference', 'like', '%'.$this->search.'%');
            });
        }
        
        $movements = $query->latest()->paginate($this->perPage);
        return view('livewire.inventory.stock-movements-table', ['movements' => $movements]);
    }
}