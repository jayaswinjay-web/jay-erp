<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

class LeaveApplicationService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = LeaveApplication::with(['employee', 'leaveType', 'approvedBy']);
        if (auth()->check() && auth()->user()->company_id) {
            $q->where('company_id', auth()->user()->company_id);
        }
        return $q->paginate(20);
    }

    public function find(string $id) {
        return LeaveApplication::with(['employee', 'leaveType'])->find($id);
    }

    public function create($company, array $data) {
        $employee = Employee::where('user_id', auth()->id())
            ->where('company_id', $company->id)
            ->first();

        if (!$employee) {
            throw new \Exception('No employee record found for this user');
        }

        $start = \Carbon\Carbon::parse($data['start_date']);
        $end = \Carbon\Carbon::parse($data['end_date']);
        $totalDays = 0;
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if (!$d->isWeekend()) $totalDays++;
        }
        if ($totalDays <= 0) $totalDays = 1;

        $application = LeaveApplication::create([
            'id' => (string) \Illuminate\Support\Str::ulid(),
            'company_id' => $company->id,
            'employee_id' => $employee->id,
            'leave_type_id' => $data['leave_type_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'total_days' => $totalDays,
            'reason' => $data['reason'] ?? '',
            'status' => 'pending',
        ]);

        return $application;
    }

    public function update($leaveApplication, array $data) {
        $leaveApplication->update($data);
        return $leaveApplication;
    }

    public function delete(string $id) {
        return LeaveApplication::destroy($id);
    }

    public function canApprove($leaveApplication, $user = null): bool
    {
        $user = $user ?: auth()->user();
        if (!$user) return false;

        if ($user->hasRole('Super Admin') || $user->hasRole('Enterprise Admin')) {
            return true;
        }

        $approver = Employee::where('user_id', $user->id)
            ->where('company_id', $leaveApplication->company_id)
            ->first();

        if (!$approver) return false;

        $subordinateIds = $approver->subordinates()->pluck('id')->toArray();

        return in_array($leaveApplication->employee_id, $subordinateIds);
    }

    public function approve($leaveApplication) {
        if (!$this->canApprove($leaveApplication)) {
            throw new \Exception('You are not authorized to approve this leave request');
        }

        $leaveApplication->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $balance = LeaveBalance::where('employee_id', $leaveApplication->employee_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $leaveApplication->start_date->year)
            ->first();

        if ($balance) {
            $balance->increment('taken', $leaveApplication->total_days);
            $balance->decrement('available', $leaveApplication->total_days);
        }

        return $leaveApplication;
    }

    public function reject($leaveApplication) {
        if (!$this->canApprove($leaveApplication)) {
            throw new \Exception('You are not authorized to reject this leave request');
        }

        $leaveApplication->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return $leaveApplication;
    }

    public function getPendingForApproval($company): array
    {
        $user = auth()->user();

        $query = LeaveApplication::with(['employee.user', 'leaveType'])
            ->where('company_id', $company->id)
            ->where('status', 'pending');

        if ($user->hasRole('Super Admin') || $user->hasRole('Enterprise Admin')) {
            return $query->orderBy('created_at', 'desc')->get()->toArray();
        }

        $approver = Employee::where('user_id', $user->id)
            ->where('company_id', $company->id)
            ->first();

        if (!$approver) return [];

        $subordinateIds = $approver->subordinates()->pluck('id')->toArray();
        if (empty($subordinateIds)) return [];

        return $query->whereIn('employee_id', $subordinateIds)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }

    public function getCalendar($company) {
        return LeaveApplication::with(['employee', 'leaveType'])
            ->where('company_id', $company->id)
            ->whereIn('status', ['approved', 'pending'])
            ->orderBy('start_date')
            ->get()
            ->map(function ($leave) {
                return [
                    'id' => $leave->id,
                    'employee' => $leave->employee?->user?->name ?? 'Unknown',
                    'type' => $leave->leaveType?->name ?? 'Leave',
                    'start' => $leave->start_date->format('Y-m-d'),
                    'end' => $leave->end_date->format('Y-m-d'),
                    'status' => $leave->status,
                ];
            })->toArray();
    }

    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = LeaveApplication::query();
        if ($companyId) $q->where('company_id', $companyId);
        $total = $q->count();
        $byStatus = $q->select(\Illuminate\Support\Facades\DB::raw('status, count(*) as count'))
            ->groupBy('status')->pluck('count', 'status')->toArray();
        return ['total' => $total, 'by_status' => $byStatus];
    }
}
