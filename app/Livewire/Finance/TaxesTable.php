<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tax;

class TaxesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $rate = 0;
    public $type = 'sales';
    public $isCompound = false;
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:sales,purchase,both',
            'isCompound' => 'boolean',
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
        $tax = Tax::find($id);
        if ($tax) {
            $this->editId = $tax->id;
            $this->name = $tax->name ?? '';
            $this->rate = $tax->rate ?? 0;
            $this->type = $tax->type ?? 'sales';
            $this->isCompound = $tax->is_compound ?? false;
            $this->status = $tax->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'rate' => $this->rate,
            'type' => $this->type,
            'is_compound' => $this->isCompound,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Tax::find($this->editId)->update($data);
            session()->flash('success', 'Tax updated successfully');
        } else {
            Tax::create($data);
            session()->flash('success', 'Tax created successfully');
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
            Tax::find($this->deleteId)->delete();
            session()->flash('success', 'Tax deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->rate = 0;
        $this->type = 'sales';
        $this->isCompound = false;
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Tax::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $taxes = $query->latest()->paginate(20);
        return view('livewire.finance.taxes-table', ['taxes' => $taxes]);
    }
}
