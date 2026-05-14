<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Warehouse;

class WarehousesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $code = '';
    public $address1 = '';
    public $address2 = '';
    public $city = '';
    public $state = '';
    public $postalCode = '';
    public $country = '';
    public $phone = '';
    public $email = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postalCode' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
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
        $warehouse = Warehouse::find($id);
        if ($warehouse) {
            $this->editId = $warehouse->id;
            $this->name = $warehouse->name;
            $this->code = $warehouse->code;
            $this->address1 = $warehouse->address_line1 ?? '';
            $this->address2 = $warehouse->address_line2 ?? '';
            $this->city = $warehouse->city ?? '';
            $this->state = $warehouse->state ?? '';
            $this->postalCode = $warehouse->postal_code ?? '';
            $this->country = $warehouse->country ?? '';
            $this->phone = $warehouse->phone ?? '';
            $this->email = $warehouse->email ?? '';
            $this->status = $warehouse->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'code' => $this->code,
            'address_line1' => $this->address1,
            'address_line2' => $this->address2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'phone' => $this->phone,
            'email' => $this->email,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Warehouse::find($this->editId)->update($data);
            session()->flash('success', 'Warehouse updated successfully');
        } else {
            Warehouse::create($data);
            session()->flash('success', 'Warehouse created successfully');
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
            Warehouse::find($this->deleteId)->delete();
            session()->flash('success', 'Warehouse deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->code = '';
        $this->address1 = '';
        $this->address2 = '';
        $this->city = '';
        $this->state = '';
        $this->postalCode = '';
        $this->country = '';
        $this->phone = '';
        $this->email = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Warehouse::query();
        $companyId = session('active_company_id'); if ($companyId) $query->where('company_id', session('active_company_id'));
        if ($this->search) $query->where(function($q) { $q->where('name', 'like', '%'.$this->search.'%')->orWhere('code', 'like', '%'.$this->search.'%'); });
        if ($this->statusFilter) $query->where('status', $this->statusFilter);
        $warehouses = $query->latest()->paginate(20);
        return view('livewire.inventory.warehouses-table', ['warehouses' => $warehouses]);
    }
}
