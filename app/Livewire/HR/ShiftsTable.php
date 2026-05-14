<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Shift;
use Illuminate\Support\Str;

class ShiftsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $startTime = '';
    public $endTime = '';
    public $isActive = true;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'startTime' => 'required',
            'endTime' => 'required',
            'isActive' => 'boolean',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $shift = Shift::find($id);
        if ($shift) {
            $this->editId = $shift->id;
            $this->name = $shift->name ?? '';
            $this->startTime = $shift->start_time ? $shift->start_time->format('H:i') : '';
            $this->endTime = $shift->end_time ? $shift->end_time->format('H:i') : '';
            $this->isActive = $shift->is_active ?? true;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'start_time' => $this->startTime ? now()->setTimeFromTimeString($this->startTime) : null,
            'end_time' => $this->endTime ? now()->setTimeFromTimeString($this->endTime) : null,
            'is_active' => $this->isActive,
        ];
        if ($this->editId) {
            Shift::find($this->editId)->update($data);
            session()->flash('success', 'Shift updated successfully');
        } else {
            $data['id'] = (string) Str::uuid();
            Shift::create($data);
            session()->flash('success', 'Shift created successfully');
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
            Shift::find($this->deleteId)->delete();
            session()->flash('success', 'Shift deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->startTime = '';
        $this->endTime = '';
        $this->isActive = true;
        $this->showForm = false;
    }

    public function render()
    {
        $query = Shift::query();
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        if ($this->statusFilter) {
            $query->where('is_active', $this->statusFilter === 'active');
        }
        $shifts = $query->latest()->paginate(20);
        return view('livewire.hr.shifts-table', ['shifts' => $shifts]);
    }
}
