<?php

namespace App\Livewire\Hr;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Applicant;

class ApplicantsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $jobFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name;
    public $email;
    public $phone;
    public $jobPositionId;
    public $stage = 'applied';
    public $notes;
    public $error;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'jobPositionId' => 'required|exists:job_positions,id',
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
        $a = Applicant::findOrFail($id);
        $this->editId = $id;
        $this->name = $a->name;
        $this->email = $a->email;
        $this->phone = $a->phone;
        $this->jobPositionId = $a->job_position_id;
        $this->stage = $a->stage;
        $this->notes = $a->notes;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = null;
        $this->email = null;
        $this->phone = null;
        $this->jobPositionId = null;
        $this->stage = 'applied';
        $this->notes = null;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $parts = explode(' ', trim($this->name), 2);
        $data = [
                'first_name' => $parts[0] ?: $this->name,
                'last_name' => $parts[1] ?? '',
                'email' => $this->email,
                'phone' => $this->phone,
                'job_position_id' => $this->jobPositionId,
                'stage' => $this->stage,
                'notes' => $this->notes,
            ];
            if ($this->editId) {
                Applicant::where('id', $this->editId)->update($data);
            } else {
                Applicant::create(array_merge($data, [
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
        Applicant::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = Applicant::with('jobPosition');
        if ($this->search) {
            $query->where('first_name', 'like', '%' . $this->search . '%')->orWhere('last_name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%');
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        if ($this->jobFilter) {
            $query->where('job_position_id', $this->jobFilter);
        }
        $applicants = $query->latest()->paginate(20);
        $jobPositions = \App\Models\JobPosition::where('publish_on_careers_page', true)->get();
        return view('livewire.hr.applicants-table', compact('applicants', 'jobPositions'));
    }
}
