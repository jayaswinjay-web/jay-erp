<?php

namespace App\Livewire\Inventory;

use Livewire\Component;

class ProductForm extends Component
{
    public $productId = null;
    public $name = '';
    public $sku = '';
    public $category = '';
    public $price = '';
    public $stock = 0;
    public $description = '';

    protected $rules = [
        'name' => 'required|min:2',
        'sku' => 'required|unique:products,sku',
        'category' => 'required',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
    ];

    public function save()
    {
        $this->validate();
        $this->dispatch('product-saved');
        $this->reset(['name', 'sku', 'category', 'price', 'stock', 'description']);
    }

    public function render()
    {
        return view('livewire.inventory.product-form');
    }
}