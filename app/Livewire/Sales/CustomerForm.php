<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Customer;

class CustomerForm extends Component
{
    public $customerId = null;
    public $companyName = '';
    public $contactPerson = '';
    public $email = '';
    public $phone = '';
    public $addressLine1 = '';
    public $addressLine2 = '';
    public $city = '';
    public $state = '';
    public $postalCode = '';
    public $country = '';
    public $taxNumber = '';
    public $status = 'active';

    protected $rules = [
        'companyName' => 'required|min:2',
        'contactPerson' => 'nullable|string',
        'email' => 'required|email',
        'phone' => 'nullable',
        'addressLine1' => 'nullable',
        'addressLine2' => 'nullable',
        'city' => 'nullable',
        'state' => 'nullable',
        'postalCode' => 'nullable',
        'country' => 'nullable',
        'taxNumber' => 'nullable',
        'status' => 'required|in:active,inactive',
    ];

    public function mount($customerId = null)
    {
        if ($customerId) {
            $this->customerId = $customerId;
            $customer = Customer::where('id', $customerId)->where('company_id', session('active_company_id'))->first();
            if ($customer) {
                $this->companyName = $customer->company_name ?? '';
                $this->contactPerson = $customer->contact_person ?? '';
                $this->email = $customer->email ?? '';
                $this->phone = $customer->phone ?? '';
                $this->addressLine1 = $customer->address_line1 ?? '';
                $this->addressLine2 = $customer->address_line2 ?? '';
                $this->city = $customer->city ?? '';
                $this->state = $customer->state ?? '';
                $this->postalCode = $customer->postal_code ?? '';
                $this->country = $customer->country ?? '';
                $this->taxNumber = $customer->tax_number ?? '';
                $this->status = $customer->status ?? 'active';
            }
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'company_name' => $this->companyName,
            'contact_person' => $this->contactPerson ?: '-',
            'email' => $this->email,
            'phone' => $this->phone,
            'billing_address_line1' => $this->addressLine1,
            'billing_address_line2' => $this->addressLine2,
            'billing_city' => $this->city,
            'billing_state' => $this->state,
            'billing_postal_code' => $this->postalCode,
            'billing_country' => $this->country,
            'shipping_address_line1' => $this->addressLine1,
            'shipping_address_line2' => $this->addressLine2,
            'shipping_city' => $this->city,
            'shipping_state' => $this->state,
            'shipping_postal_code' => $this->postalCode,
            'shipping_country' => $this->country,
            'tax_number' => $this->taxNumber,
            'status' => $this->status,
            'updated_by' => auth()->id(),
        ];
        if ($this->customerId) {
            Customer::where('id', $this->customerId)->where('company_id', session('active_company_id'))->update($data);
            session()->flash('success', 'Customer updated successfully');
        } else {
            $data['id'] = (string)\Illuminate\Support\Str::ulid();
            $data['created_by'] = auth()->id();
            Customer::create($data);
            session()->flash('success', 'Customer created successfully');
        }
        $this->dispatch('customer-saved');
        $this->reset(['companyName', 'contactPerson', 'email', 'phone', 'addressLine1', 'addressLine2', 'city', 'state', 'postalCode', 'country', 'taxNumber', 'status']);
    }

    public function render()
    {
        return view('livewire.sales.customer-form');
    }
}
