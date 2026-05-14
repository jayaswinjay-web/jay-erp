<?php

namespace App\Livewire\Purchase;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Vendor;

class VendorsTable extends Component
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
    public $address1 = '';
    public $address2 = '';
    public $city = '';
    public $state = '';
    public $postalCode = '';
    public $country = '';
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
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postalCode' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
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
        $vendor = Vendor::find($id);
        if ($vendor) {
            $this->editId = $vendor->id;
            $this->companyName = $vendor->company_name ?? '';
            $this->contactPerson = $vendor->contact_person ?? '';
            $this->email = $vendor->email ?? '';
            $this->phone = $vendor->phone ?? '';
            $this->address1 = $vendor->address_line1 ?? '';
            $this->address2 = $vendor->address_line2 ?? '';
            $this->city = $vendor->city ?? '';
            $this->state = $vendor->state ?? '';
            $this->postalCode = $vendor->postal_code ?? '';
            $this->country = $vendor->country ?? '';
            $this->paymentTerms = $vendor->payment_terms ?? 'net_30';
            $this->creditLimit = $vendor->credit_limit ?? 0;
            $this->currency = $vendor->currency ?? 'USD';
            $this->taxId = $vendor->tax_id ?? '';
            $this->category = $vendor->category ?? '';
            $this->status = $vendor->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'company_name' => $this->companyName,
            'contact_person' => $this->contactPerson,
            'email' => $this->email,
            'phone' => $this->phone,
            'address_line1' => $this->address1,
            'address_line2' => $this->address2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'payment_terms' => $this->paymentTerms,
            'credit_limit' => $this->creditLimit,
            'currency' => $this->currency,
            'tax_id' => $this->taxId,
            'category' => $this->category,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Vendor::find($this->editId)->update($data);
            session()->flash('success', 'Vendor updated successfully');
        } else {
            Vendor::create($data);
            session()->flash('success', 'Vendor created successfully');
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
            Vendor::find($this->deleteId)->delete();
            session()->flash('success', 'Vendor deleted successfully');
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
        $this->address1 = '';
        $this->address2 = '';
        $this->city = '';
        $this->state = '';
        $this->postalCode = '';
        $this->country = '';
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
        $query = Vendor::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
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
        $vendors = $query->latest()->paginate(20);
        return view('livewire.purchase.vendors-table', ['vendors' => $vendors]);
    }
}
