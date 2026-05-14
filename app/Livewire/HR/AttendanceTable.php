<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;

class AttendanceTable extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public function render()
    {
        $companyId = session('active_company_id');
        $query = \App\Models\Attendance::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('employee_name', 'like', '%'.$this->search.'%');
            });
        }
        
        $attendance = $query->latest()->paginate($this->perPage);
        return view('livewire.hr.attendance-table', ['attendance' => $attendance]);
    }
}