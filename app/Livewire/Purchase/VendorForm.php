<?php

namespace App\Livewire\Purchase;

use Livewire\Component;

class VendorForm extends Component
{
    public $vendorId = null;
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $city = '';
    public $country = '';

    protected $rules = [
        'name' => 'required|min:2',
        'email' => 'required|email',
        'phone' => 'nullable',
        'address' => 'nullable',
        'city' => 'nullable',
        'country' => 'nullable',
    ];

    public function save()
    {
        $this->validate();
        $this->dispatch('vendor-saved');
        $this->reset(['name', 'email', 'phone', 'address', 'city', 'country']);
    }

    public function render()
    {
        return view('livewire.purchase.vendor-form');
    }
}