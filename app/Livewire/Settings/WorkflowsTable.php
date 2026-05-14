<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Workflow;

class WorkflowsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name;
    public $module;
    public $trigger;
    public $conditions;
    public $actions;
    public $isActive = true;
    public $error;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'module' => 'required|string',
            'trigger' => 'required|string',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $w = Workflow::findOrFail($id);
        $this->editId = $id;
        $this->name = $w->name;
        $this->module = $w->module;
        $this->trigger = $w->trigger;
        $this->conditions = is_string($w->definition) ? $w->definition : json_encode($w->definition ?? []);
        $this->isActive = $w->is_active;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = null;
        $this->module = null;
        $this->trigger = null;
        $this->conditions = null;
        $this->isActive = true;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'name' => $this->name,
                'trigger_module' => $this->module,
                'trigger_type' => $this->trigger,
                'trigger_condition' => $this->conditions,
                'action_type' => 'send_notification',
                'action_config' => [],
                'is_active' => $this->isActive,
            ];
            if ($this->editId) {
                Workflow::where('id', $this->editId)->update($data);
                session()->flash('success', 'Workflow updated successfully');
            } else {
                Workflow::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::uuid(),
                    'company_id' => session('active_company_id'),
                    'created_by' => auth()->id(),
                ]));
                session()->flash('success', 'Workflow created successfully');
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function toggleStatus($id)
    {
        $w = Workflow::findOrFail($id);
        $w->is_active = !$w->is_active;
        $w->save();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            Workflow::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Workflow deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $query = Workflow::query();
        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        if ($this->module) {
            $query->where('module', $this->module);
        }
        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === 'active');
        }
        $workflows = $query->latest()->paginate(20);
        return view('livewire.settings.workflows-table', compact('workflows'));
    }
}
