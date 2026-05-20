<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Interview;

class InterviewsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $applicantId, $interviewerId, $interviewDate, $interviewType, $feedback, $rating, $status;
    public $error;

    protected function rules()
    {
        return [
            'applicantId' => 'required|exists:applicants,id',
            'interviewDate' => 'required|date',
            'interviewType' => 'required|string',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->interviewDate = now()->format('Y-m-d H:i');
    }

    public function openEdit($id)
    {
        $i = Interview::findOrFail($id);
        $this->editId = $id;
        $this->applicantId = $i->applicant_id;
        $this->interviewerId = $i->interviewer_id;
        $this->interviewDate = $i->interview_date?->format('Y-m-d\TH:i');
        $this->interviewType = $i->interview_type;
        $this->feedback = $i->feedback;
        $this->rating = $i->rating;
        $this->status = $i->status;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->applicantId = null;
        $this->interviewerId = null;
        $this->interviewDate = null;
        $this->interviewType = null;
        $this->feedback = null;
        $this->rating = null;
        $this->status = 'scheduled';
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'applicant_id' => $this->applicantId,
                'interviewer_id' => $this->interviewerId,
                'interview_date' => $this->interviewDate,
                'interview_type' => $this->interviewType,
                'feedback' => $this->feedback,
                'rating' => $this->rating,
                'status' => $this->status ?? 'scheduled',
            ];
            if ($this->editId) {
                Interview::where('id', $this->editId)->update($data);
            } else {
                Interview::create(array_merge($data, [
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
        Interview::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = Interview::with(['applicant', 'interviewer']);
        if ($this->search) {
            $query->whereHas('applicant', function($q) { $q->where('first_name', 'like', '%'.$this->search.'%')->orWhere('last_name', 'like', '%'.$this->search.'%'); });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $interviews = $query->latest('interview_date')->paginate(20);
        $applicants = \App\Models\Applicant::where('company_id', session('active_company_id'))->get();
        $interviewers = \App\Models\User::whereHas('companies', function($q) { $q->where('company_id', session('active_company_id')); })->get();
        return view('livewire.hr.interviews-table', compact('interviews', 'applicants', 'interviewers'));
    }
}
