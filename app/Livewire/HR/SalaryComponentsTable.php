<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SalaryComponent;
use Illuminate\Support\Str;

class SalaryComponentsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $typeFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $type = 'earning';
    public $calculationType = 'fixed';
    public $value = 0;
    public $appliesTo = 'all';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:earning,deduction',
            'calculationType' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'appliesTo' => 'required|in:all,full_time,part_time,contract',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $component = SalaryComponent::find($id);
        if ($component) {
            $this->editId = $component->id;
            $this->name = $component->name ?? '';
            $this->type = $component->type ?? 'earning';
            $this->calculationType = $component->calculation_type ?? 'fixed';
            $this->value = $component->value ?? 0;
            $this->appliesTo = $component->applies_to ?? 'all';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'type' => $this->type,
            'calculation_type' => $this->calculationType,
            'value' => $this->value,
            'applies_to' => $this->appliesTo,
        ];
        if ($this->editId) {
            SalaryComponent::find($this->editId)->update($data);
            session()->flash('success', 'Salary component updated successfully');
        } else {
            $data['id'] = (string) Str::uuid();
            SalaryComponent::create($data);
            session()->flash('success', 'Salary component created successfully');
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
            SalaryComponent::find($this->deleteId)->delete();
            session()->flash('success', 'Salary component deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->type = 'earning';
        $this->calculationType = 'fixed';
        $this->value = 0;
        $this->appliesTo = 'all';
        $this->showForm = false;
    }

    public function render()
    {
        $query = SalaryComponent::query();
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }
        $components = $query->latest()->paginate(20);
        return view('livewire.hr.salary-components-table', ['components' => $components]);
    }
}
