<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JobPosition;

class JobPositionsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $title;
    public $departmentId;
    public $status = 'open';
    public $publishOnCareersPage = false;
    public $jobDescription;
    public $requirements;
    public $salaryMin;
    public $salaryMax;
    public $headcountRequired = 1;
    public $error;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'departmentId' => 'nullable|exists:departments,id',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $jp = JobPosition::findOrFail($id);
        $this->editId = $id;
        $this->title = $jp->title;
        $this->departmentId = $jp->department_id;
        $this->status = $jp->status;
        $this->publishOnCareersPage = $jp->publish_on_careers_page;
        $this->jobDescription = $jp->job_description;
        $this->requirements = $jp->requirements;
        $this->salaryMin = $jp->salary_min;
        $this->salaryMax = $jp->salary_max;
        $this->headcountRequired = $jp->headcount_required;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->title = null;
        $this->departmentId = null;
        $this->status = 'open';
        $this->publishOnCareersPage = false;
        $this->jobDescription = null;
        $this->requirements = null;
        $this->salaryMin = null;
        $this->salaryMax = null;
        $this->headcountRequired = 1;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'title' => $this->title,
                'department_id' => $this->departmentId,
                'status' => $this->status,
                'publish_on_careers_page' => $this->publishOnCareersPage,
                'job_description' => $this->jobDescription,
                'requirements' => $this->requirements,
                'salary_min' => $this->salaryMin,
                'salary_max' => $this->salaryMax,
                'headcount_required' => $this->headcountRequired,
            ];
            if ($this->editId) {
                JobPosition::where('id', $this->editId)->update($data);
            } else {
                JobPosition::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::uuid(),
                    'company_id' => session('active_company_id'),
                ]));
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function delete($id)
    {
        JobPosition::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = JobPosition::with('department');
        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }
        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }
        $positions = $query->latest()->paginate(20);
        $departments = \App\Models\Department::where('company_id', session('active_company_id'))->get();
        return view('livewire.hr.job-positions-table', compact('positions', 'departments'));
    }
}
