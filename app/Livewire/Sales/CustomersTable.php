<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;

class CustomersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $companyName = '';
    public $contactPerson = '';
    public $email = '';
    public $phone = '';
    public $billingAddress1 = '';
    public $billingCity = '';
    public $billingState = '';
    public $billingPostalCode = '';
    public $billingCountry = '';
    public $shippingAddress1 = '';
    public $shippingCity = '';
    public $shippingState = '';
    public $shippingPostalCode = '';
    public $shippingCountry = '';
    public $paymentTerms = 'net_30';
    public $creditLimit = 0;
    public $currency = 'USD';
    public $taxId = '';
    public $category = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'companyName' => 'required|string|max:255',
            'contactPerson' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'billingAddress1' => 'nullable|string|max:255',
            'billingCity' => 'nullable|string|max:100',
            'billingState' => 'nullable|string|max:100',
            'billingPostalCode' => 'nullable|string|max:20',
            'billingCountry' => 'nullable|string|max:100',
            'shippingAddress1' => 'nullable|string|max:255',
            'shippingCity' => 'nullable|string|max:100',
            'shippingState' => 'nullable|string|max:100',
            'shippingPostalCode' => 'nullable|string|max:20',
            'shippingCountry' => 'nullable|string|max:100',
            'paymentTerms' => 'required|in:net_15,net_30,net_45,net_60,upon_receipt',
            'creditLimit' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'taxId' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $this->editId = $customer->id;
            $this->companyName = $customer->company_name ?? '';
            $this->contactPerson = $customer->contact_person ?? '';
            $this->email = $customer->email ?? '';
            $this->phone = $customer->phone ?? '';
            $this->billingAddress1 = $customer->billing_address_line1 ?? '';
            $this->billingCity = $customer->billing_city ?? '';
            $this->billingState = $customer->billing_state ?? '';
            $this->billingPostalCode = $customer->billing_postal_code ?? '';
            $this->billingCountry = $customer->billing_country ?? '';
            $this->shippingAddress1 = $customer->shipping_address_line1 ?? '';
            $this->shippingCity = $customer->shipping_city ?? '';
            $this->shippingState = $customer->shipping_state ?? '';
            $this->shippingPostalCode = $customer->shipping_postal_code ?? '';
            $this->shippingCountry = $customer->shipping_country ?? '';
            $this->paymentTerms = $customer->payment_terms ?? 'net_30';
            $this->creditLimit = $customer->credit_limit ?? 0;
            $this->currency = $customer->currency ?? 'USD';
            $this->taxId = $customer->tax_id ?? '';
            $this->category = $customer->category ?? '';
            $this->status = $customer->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $companyId = session('active_company_id');
        
        $data = [
            'company_id' => $companyId,
            'company_name' => $this->companyName,
            'contact_person' => $this->contactPerson,
            'email' => $this->email,
            'phone' => $this->phone,
            'billing_address_line1' => $this->billingAddress1,
            'billing_city' => $this->billingCity,
            'billing_state' => $this->billingState,
            'billing_postal_code' => $this->billingPostalCode,
            'billing_country' => $this->billingCountry,
            'shipping_address_line1' => $this->shippingAddress1,
            'shipping_city' => $this->shippingCity,
            'shipping_state' => $this->shippingState,
            'shipping_postal_code' => $this->shippingPostalCode,
            'shipping_country' => $this->shippingCountry,
            'payment_terms' => $this->paymentTerms,
            'credit_limit' => $this->creditLimit,
            'currency' => $this->currency,
            'tax_id' => $this->taxId,
            'category' => $this->category,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Customer::find($this->editId)->update($data);
            session()->flash('success', 'Customer updated successfully');
        } else {
            Customer::create($data);
            session()->flash('success', 'Customer created successfully');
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
            Customer::find($this->deleteId)->delete();
            session()->flash('success', 'Customer deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->companyName = '';
        $this->contactPerson = '';
        $this->email = '';
        $this->phone = '';
        $this->billingAddress1 = '';
        $this->billingCity = '';
        $this->billingState = '';
        $this->billingPostalCode = '';
        $this->billingCountry = '';
        $this->shippingAddress1 = '';
        $this->shippingCity = '';
        $this->shippingState = '';
        $this->shippingPostalCode = '';
        $this->shippingCountry = '';
        $this->paymentTerms = 'net_30';
        $this->creditLimit = 0;
        $this->currency = 'USD';
        $this->taxId = '';
        $this->category = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = Customer::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('company_name', 'like', '%'.$this->search.'%')
                  ->orWhere('contact_person', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $customers = $query->latest()->paginate(20);
        return view('livewire.sales.customers-table', ['customers' => $customers]);
    }
}
