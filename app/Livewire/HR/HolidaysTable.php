<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Holiday;
use Illuminate\Support\Str;

class HolidaysTable extends Component
{
    use WithPagination;

    public $search = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $holidayDate = '';
    public $isMandatory = true;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'holidayDate' => 'required|date',
            'isMandatory' => 'boolean',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $holiday = Holiday::find($id);
        if ($holiday) {
            $this->editId = $holiday->id;
            $this->name = $holiday->name ?? '';
            $this->holidayDate = $holiday->date ? $holiday->date->format('Y-m-d') : '';
            $this->isMandatory = $holiday->is_mandatory ?? true;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'date' => $this->holidayDate,
            'is_mandatory' => $this->isMandatory,
        ];
        if ($this->editId) {
            Holiday::find($this->editId)->update($data);
            session()->flash('success', 'Holiday updated successfully');
        } else {
            $data['id'] = (string) Str::uuid();
            Holiday::create($data);
            session()->flash('success', 'Holiday created successfully');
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
            Holiday::find($this->deleteId)->delete();
            session()->flash('success', 'Holiday deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->holidayDate = '';
        $this->isMandatory = true;
        $this->showForm = false;
    }

    public function render()
    {
        $query = Holiday::query();
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        $holidays = $query->orderBy('date')->paginate(20);
        return view('livewire.hr.holidays-table', ['holidays' => $holidays]);
    }
}
