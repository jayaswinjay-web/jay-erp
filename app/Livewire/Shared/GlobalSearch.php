<?php

namespace App\Livewire\Shared;

use Livewire\Component;

class GlobalSearch extends Component
{
    public $search = '';
    public $results = [];
    public $showResults = false;

    public function updatedSearch()
    {
        if (strlen($this->search) >= 2) {
            $this->results = [
                ['type' => 'Customer', 'name' => 'ABC Corporation', 'url' => '/sales/customers'],
                ['type' => 'Invoice', 'name' => 'INV-001', 'url' => '/sales/invoices'],
            ];
            $this->showResults = true;
        } else {
            $this->showResults = false;
        }
    }

    public function render()
    {
        return view('livewire.shared.global-search');
    }
}