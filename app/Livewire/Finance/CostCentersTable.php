<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CostCenter;
use Illuminate\Support\Str;

class CostCentersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $code = '';
    public $name = '';
    public $description = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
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
        $costCenter = CostCenter::find($id);
        if ($costCenter) {
            $this->editId = $costCenter->id;
            $this->code = $costCenter->code ?? '';
            $this->name = $costCenter->name ?? '';
            $this->description = $costCenter->description ?? '';
            $this->status = $costCenter->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
        ];
        if ($this->editId) {
            CostCenter::find($this->editId)->update($data);
            session()->flash('success', 'Cost center updated successfully');
        } else {
            $data['id'] = (string) Str::uuid();
            CostCenter::create($data);
            session()->flash('success', 'Cost center created successfully');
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
            CostCenter::find($this->deleteId)->delete();
            session()->flash('success', 'Cost center deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->code = '';
        $this->name = '';
        $this->description = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = CostCenter::query();
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('code', 'like', '%'.$this->search.'%')
                  ->orWhere('name', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $costCenters = $query->latest()->paginate(20);
        return view('livewire.finance.cost-centers-table', ['costCenters' => $costCenters]);
    }
}
