<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    use ScopesCompany;

    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $attendances = \App\Models\Attendance::where('company_id', $company->id)->paginate(20);
        return view('hr/attendance.index', compact('attendances'));
    }

    public function checkIn(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->attendanceService->checkIn($company, auth()->user(), $request->all());
        return redirect()->back()->with('success', 'Checked in successfully');
    }

    public function checkOut(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->attendanceService->checkOut($company, auth()->user(), $request->all());
        return redirect()->back()->with('success', 'Checked out successfully');
    }

    public function report(Request $request)
    {
        $company = $this->currentCompany();
        
        $report = $this->attendanceService->generateReport($company, $request->all());
        return view('hr/attendance.report', compact('report'));
    }
}
