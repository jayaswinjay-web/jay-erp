<?php

namespace App\Livewire\Manufacturing;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\WorkCenter;

class WorkCentersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $code = '';
    public $description = '';
    public $capacityPerHour = 0;
    public $costPerHour = 0;
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:work_centers,code,' . $this->editId,
            'description' => 'nullable|string|max:255',
            'capacityPerHour' => 'nullable|numeric|min:0',
            'costPerHour' => 'nullable|numeric|min:0',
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
        $workCenter = WorkCenter::find($id);
        if ($workCenter) {
            $this->editId = $workCenter->id;
            $this->name = $workCenter->name ?? '';
            $this->code = $workCenter->code ?? '';
            $this->description = $workCenter->description ?? '';
            $this->capacityPerHour = $workCenter->capacity_per_hour ?? 0;
            $this->costPerHour = $workCenter->cost_per_hour ?? 0;
            $this->status = $workCenter->status ?? 'active';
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
            'description' => $this->description,
            'capacity_per_hour' => $this->capacityPerHour,
            'cost_per_hour' => $this->costPerHour,
            'status' => $this->status,
        ];
        if ($this->editId) {
            WorkCenter::find($this->editId)->update($data);
            session()->flash('success', 'Work Center updated successfully');
        } else {
            WorkCenter::create($data);
            session()->flash('success', 'Work Center created successfully');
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
            WorkCenter::find($this->deleteId)->delete();
            session()->flash('success', 'Work Center deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->code = '';
        $this->description = '';
        $this->capacityPerHour = 0;
        $this->costPerHour = 0;
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = WorkCenter::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('code', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $workCenters = $query->latest()->paginate(20);
        return view('livewire.manufacturing.work-centers-table', ['workCenters' => $workCenters]);
    }
}
