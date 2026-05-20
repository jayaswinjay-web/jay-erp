<?php

namespace App\Livewire\Manufacturing;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\QualityChecklist;

class QualityChecklistsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $description = '';
    public $isActive = true;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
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
        $checklist = QualityChecklist::find($id);
        if ($checklist) {
            $this->editId = $checklist->id;
            $this->name = $checklist->name ?? '';
            $this->description = $checklist->description ?? '';
            $this->isActive = $checklist->is_active ?? true;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
        if ($this->editId) {
            QualityChecklist::find($this->editId)->update($data);
            session()->flash('success', 'Quality Checklist updated successfully');
        } else {
            QualityChecklist::create($data);
            session()->flash('success', 'Quality Checklist created successfully');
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
            QualityChecklist::find($this->deleteId)->delete();
            session()->flash('success', 'Quality Checklist deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->description = '';
        $this->isActive = true;
        $this->showForm = false;
    }

    public function render()
    {
        $query = QualityChecklist::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === 'active');
        }
        $checklists = $query->latest()->paginate(20);
        return view('livewire.manufacturing.quality-checklists-table', ['checklists' => $checklists]);
    }
}
