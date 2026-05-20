<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\LeaveType\StoreLeaveTypeRequest;
use App\Http\Requests\LeaveType\UpdateLeaveTypeRequest;
use App\Models\LeaveType;
use App\Services\LeaveTypeService;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    use ScopesCompany;

    protected $leaveTypeService;

    public function __construct(LeaveTypeService $leaveTypeService)
    {
        $this->leaveTypeService = $leaveTypeService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $leaveTypes = LeaveType::where('company_id', $company->id)->paginate(20);
        return view('hr/leave-types.index', compact('leaveTypes'));
    }

    public function create()
    {
        
        return view('hr/leave-types.create');
    }

    public function store(StoreLeaveTypeRequest $request)
    {
        $company = $this->currentCompany();
        
        $leaveType = $this->leaveTypeService->create($company, $request->validated());
        return redirect()->route('leave-types.index')->with('success', 'Leave type created successfully');
    }

    public function show(LeaveType $leaveType)
    {
        
        return view('hr/leave-types.show', compact('leaveType'));
    }

    public function edit(LeaveType $leaveType)
    {
        
        return view('hr/leave-types.edit', compact('leaveType'));
    }

    public function update(UpdateLeaveTypeRequest $request, LeaveType $leaveType)
    {
        
        $this->leaveTypeService->update($leaveType, $request->validated());
        return redirect()->route('leave-types.index')->with('success', 'Leave type updated successfully');
    }

    public function destroy(LeaveType $leaveType)
    {
        
        $leaveType->delete();
        return redirect()->route('leave-types.index')->with('success', 'Leave type deleted successfully');
    }
}
