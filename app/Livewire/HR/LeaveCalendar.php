<?php

namespace App\Livewire\HR;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\Company;
use App\Models\Employee;
use Livewire\Component;

class LeaveCalendar extends Component
{
    public $leaves = [];
    public $leaveTypes = [];
    public $balances = [];
    public $pendingApprovals = [];
    public $isApprover = false;

    public $showForm = false;
    public $leave_type_id = '';
    public $start_date = '';
    public $end_date = '';
    public $reason = '';
    public $total_days = 0;

    public $activeTab = 'my-leaves';
    public $successMessage = '';
    public $errorMessage = '';

    public $rejectReason = '';
    public $rejectingId = null;

    public function mount() { $this->loadData(); }

    public function loadData() {
        $companyId = session('active_company_id');
        $user = auth()->user();

        $this->leaveTypes = LeaveType::where('company_id', $companyId)
            ->get()->toArray();

        $employee = Employee::where('user_id', auth()->id())
            ->where('company_id', $companyId)
            ->first();

        if ($employee) {
            $this->leaves = LeaveApplication::with(['leaveType', 'approvedBy'])
                ->where('employee_id', $employee->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->toArray();

            $this->balances = LeaveBalance::with('leaveType')
                ->where('employee_id', $employee->id)
                ->where('year', now()->year)
                ->get()
                ->toArray();
        }

        $service = app(\App\Services\LeaveApplicationService::class);
        $this->pendingApprovals = $service->getPendingForApproval(Company::find($companyId));

        if ($user->hasRole('Super Admin') || $user->hasRole('Enterprise Admin')) {
            $this->isApprover = true;
        } elseif ($employee && $employee->subordinates()->count() > 0) {
            $this->isApprover = true;
        }
    }

    public function updated($propertyName) {
        if (in_array($propertyName, ['start_date', 'end_date', 'leave_type_id'])) {
            $this->calculateDays();
        }
    }

    public function calculateDays() {
        if ($this->start_date && $this->end_date) {
            $start = \Carbon\Carbon::parse($this->start_date);
            $end = \Carbon\Carbon::parse($this->end_date);
            $days = 0;
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                if (!$d->isWeekend()) $days++;
            }
            $this->total_days = $days > 0 ? $days : 1;
        }
    }

    public function toggleForm() {
        $this->showForm = !$this->showForm;
        $this->resetForm();
    }

    public function resetForm() {
        $this->leave_type_id = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->reason = '';
        $this->total_days = 0;
        $this->successMessage = '';
        $this->errorMessage = '';
    }

    public function apply() {
        $this->validate([
            'leave_type_id' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:500',
        ]);

        $companyId = session('active_company_id');
        $company = Company::find($companyId);

        try {
            $service = app(\App\Services\LeaveApplicationService::class);
            $service->create($company, [
                'leave_type_id' => $this->leave_type_id,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'reason' => $this->reason,
            ]);

            $this->successMessage = 'Leave application submitted successfully!';
            $this->resetForm();
            $this->loadData();
            $this->showForm = false;
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function cancelLeave($id) {
        $leave = LeaveApplication::find($id);
        if ($leave && $leave->status === 'pending') {
            $leave->update(['status' => 'cancelled']);
            $this->loadData();
        }
    }

    public function approveLeave($id) {
        try {
            $leave = LeaveApplication::find($id);
            if ($leave) {
                $service = app(\App\Services\LeaveApplicationService::class);
                $service->approve($leave);
                $this->successMessage = 'Leave approved successfully';
                $this->loadData();
            }
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmReject($id) {
        $this->rejectingId = $id;
        $this->rejectReason = '';
    }

    public function rejectLeave() {
        if (!$this->rejectingId) return;

        try {
            $leave = LeaveApplication::find($this->rejectingId);
            if ($leave) {
                $leave->update([
                    'status' => 'rejected',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'rejection_reason' => $this->rejectReason,
                ]);
                $this->successMessage = 'Leave rejected';
                $this->loadData();
            }
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }

        $this->rejectingId = null;
        $this->rejectReason = '';
    }

    public function cancelReject() {
        $this->rejectingId = null;
        $this->rejectReason = '';
    }

    public function render() {
        return view('livewire.hr.leave-calendar');
    }
}
