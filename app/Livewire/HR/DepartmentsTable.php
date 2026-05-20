<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Department;
use App\Models\User;

class DepartmentsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $code = '';
    public $name = '';
    public $headId = '';
    public $description = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'headId' => 'nullable|exists:users,id',
            'description' => 'nullable|string|max:255',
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
        $department = Department::find($id);
        if ($department) {
            $this->editId = $department->id;
            $this->code = $department->code ?? '';
            $this->name = $department->name ?? '';
            $this->headId = $department->head_id ?? '';
            $this->description = $department->description ?? '';
            $this->status = $department->status ?? 'active';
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
            'head_id' => $this->headId ?: null,
            'description' => $this->description,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Department::find($this->editId)->update($data);
            session()->flash('success', 'Department updated successfully');
        } else {
            Department::create($data);
            session()->flash('success', 'Department created successfully');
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
            Department::find($this->deleteId)->delete();
            session()->flash('success', 'Department deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->code = '';
        $this->name = '';
        $this->headId = '';
        $this->description = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = Department::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('code', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $departments = $query->with('head')->latest()->paginate(20);
        $users = User::where('company_id', session('active_company_id') ?? '')->get();
        return view('livewire.hr.departments-table', ['departments' => $departments, 'users' => $users]);
    }
}
