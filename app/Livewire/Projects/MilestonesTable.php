<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Milestone;
use App\Models\Project;

class MilestonesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $projectId = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $description = '';
    public $dueDate = '';
    public $status = 'not_started';
    public $completionPercent = 0;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'dueDate' => 'required|date',
            'status' => 'required|in:not_started,in_progress,completed',
            'completionPercent' => 'nullable|integer|min:0|max:100',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $milestone = Milestone::find($id);
        if ($milestone) {
            $this->editId = $milestone->id;
            $this->name = $milestone->name ?? '';
            $this->description = $milestone->description ?? '';
            $this->dueDate = $milestone->due_date ? $milestone->due_date->format('Y-m-d') : '';
            $this->status = $milestone->status ?? 'not_started';
            $this->completionPercent = $milestone->completion_percent ?? 0;
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'project_id' => $this->projectId,
            'name' => $this->name,
            'description' => $this->description,
            'due_date' => $this->dueDate,
            'status' => $this->status,
            'completion_percent' => $this->completionPercent,
        ];
        if ($this->editId) {
            Milestone::find($this->editId)->update($data);
            session()->flash('success', 'Milestone updated successfully');
        } else {
            Milestone::create($data);
            session()->flash('success', 'Milestone created successfully');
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
            Milestone::find($this->deleteId)->delete();
            session()->flash('success', 'Milestone deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->description = '';
        $this->dueDate = '';
        $this->status = 'not_started';
        $this->completionPercent = 0;
        $this->showForm = false;
    }

    public function render()
    {
        $query = Milestone::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->projectId) {
            $query->where('project_id', $this->projectId);
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $milestones = $query->with('project')->latest()->paginate(20);
        $projects = Project::where('company_id', session('active_company_id') ?? '')->get();
        return view('livewire.projects.milestones-table', ['milestones' => $milestones, 'projects' => $projects]);
    }
}
