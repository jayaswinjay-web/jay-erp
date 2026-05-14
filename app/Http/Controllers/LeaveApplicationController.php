<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\LeaveApplication\StoreLeaveApplicationRequest;
use App\Http\Requests\LeaveApplication\UpdateLeaveApplicationRequest;
use App\Models\LeaveApplication;
use App\Services\LeaveApplicationService;
use Illuminate\Http\Request;

class LeaveApplicationController extends Controller
{
    use ScopesCompany;

    protected $leaveApplicationService;

    public function __construct(LeaveApplicationService $leaveApplicationService)
    {
        $this->leaveApplicationService = $leaveApplicationService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $applications = LeaveApplication::where('company_id', $company->id)->paginate(20);
        return view('hr/leave.index', compact('applications'));
    }

    public function create()
    {
        
        return view('hr/leave.create');
    }

    public function store(StoreLeaveApplicationRequest $request)
    {
        $company = $this->currentCompany();
        
        $application = $this->leaveApplicationService->create($company, $request->validated());
        return redirect()->route('leave-applications.index')->with('success', 'Leave application submitted');
    }

    public function show(LeaveApplication $leaveApplication)
    {
        
        return view('hr/leave.show', compact('leaveApplication'));
    }

    public function edit(LeaveApplication $leaveApplication)
    {
        
        return view('hr/leave.edit', compact('leaveApplication'));
    }

    public function update(UpdateLeaveApplicationRequest $request, LeaveApplication $leaveApplication)
    {
        
        $this->leaveApplicationService->update($leaveApplication, $request->validated());
        return redirect()->route('leave-applications.index')->with('success', 'Leave application updated');
    }

    public function destroy(LeaveApplication $leaveApplication)
    {
        
        $leaveApplication->delete();
        return redirect()->route('leave-applications.index')->with('success', 'Leave application deleted');
    }

    public function approve(LeaveApplication $leaveApplication)
    {
        if (!$this->leaveApplicationService->canApprove($leaveApplication)) {
            abort(403, 'You are not authorized to approve this leave request');
        }
        $this->leaveApplicationService->approve($leaveApplication);
        return redirect()->route('leave-applications.index')->with('success', 'Leave approved');
    }

    public function reject(Request $request, LeaveApplication $leaveApplication)
    {
        if (!$this->leaveApplicationService->canApprove($leaveApplication)) {
            abort(403, 'You are not authorized to reject this leave request');
        }
        $this->leaveApplicationService->reject($leaveApplication);
        return redirect()->route('leave-applications.index')->with('success', 'Leave rejected');
    }

    public function calendar()
    {
        $company = $this->currentCompany();
        
        $calendar = $this->leaveApplicationService->getCalendar($company);
        return view('hr/leave.calendar', compact('calendar'));
    }
}
