<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Timesheet;
use App\Models\Employee;
use App\Models\Task;

class TimesheetTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $employeeId = '';
    public $taskId = '';
    public $date = '';
    public $hours = 0;
    public $description = '';
    public $status = 'pending';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'employeeId' => 'required|exists:employees,id',
            'taskId' => 'required|exists:tasks,id',
            'date' => 'required|date',
            'hours' => 'required|numeric|min:0|max:24',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:pending,approved,rejected',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->date = now()->format('Y-m-d');
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $timesheet = Timesheet::find($id);
        if ($timesheet) {
            $this->editId = $timesheet->id;
            $this->employeeId = $timesheet->employee_id ?? '';
            $this->taskId = $timesheet->task_id ?? '';
            $this->date = $timesheet->date ? $timesheet->date->format('Y-m-d') : '';
            $this->hours = $timesheet->hours ?? 0;
            $this->description = $timesheet->description ?? '';
            $this->status = $timesheet->status ?? 'pending';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'employee_id' => $this->employeeId,
            'task_id' => $this->taskId,
            'date' => $this->date,
            'hours' => $this->hours,
            'description' => $this->description,
            'status' => $this->status,
        ];
        if ($this->editId) {
            Timesheet::find($this->editId)->update($data);
            session()->flash('success', 'Timesheet updated successfully');
        } else {
            Timesheet::create($data);
            session()->flash('success', 'Timesheet created successfully');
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
            Timesheet::find($this->deleteId)->delete();
            session()->flash('success', 'Timesheet deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->employeeId = '';
        $this->taskId = '';
        $this->date = now()->format('Y-m-d');
        $this->hours = 0;
        $this->description = '';
        $this->status = 'pending';
        $this->showForm = false;
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = Timesheet::with(['employee', 'task']);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('description', 'like', '%'.$this->search.'%')
                  ->orWhere('hours', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $timesheets = $query->latest('date')->paginate(20);
        $employees = Employee::where('company_id', $companyId)->get();
        $tasks = Task::where('company_id', $companyId)->get();

        return view('livewire.projects.timesheet-table', [
            'timesheets' => $timesheets,
            'employees' => $employees,
            'tasks' => $tasks,
        ]);
    }
}
