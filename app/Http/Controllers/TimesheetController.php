<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Timesheet\StoreTimesheetRequest;
use App\Http\Requests\Timesheet\UpdateTimesheetRequest;
use App\Models\Timesheet;
use App\Services\TimesheetService;
use Illuminate\Http\Request;

class TimesheetController extends Controller
{
    use ScopesCompany;

    protected $timesheetService;

    public function __construct(TimesheetService $timesheetService)
    {
        $this->timesheetService = $timesheetService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $timesheets = Timesheet::where('company_id', $company->id)->paginate(20);
        return view('projects/timesheets.index', compact('timesheets'));
    }

    public function create()
    {
        
        return view('projects/timesheets.create');
    }

    public function store(StoreTimesheetRequest $request)
    {
        $company = $this->currentCompany();
        
        $timesheet = $this->timesheetService->create($company, $request->validated());
        return redirect()->route('timesheets.index')->with('success', 'Timesheet created successfully');
    }

    public function show(Timesheet $timesheet)
    {
        
        return view('projects/timesheets.show', compact('timesheet'));
    }

    public function edit(Timesheet $timesheet)
    {
        
        return view('projects/timesheets.edit', compact('timesheet'));
    }

    public function update(UpdateTimesheetRequest $request, Timesheet $timesheet)
    {
        
        $this->timesheetService->update($timesheet, $request->validated());
        return redirect()->route('timesheets.index')->with('success', 'Timesheet updated successfully');
    }

    public function destroy(Timesheet $timesheet)
    {
        
        $timesheet->delete();
        return redirect()->route('timesheets.index')->with('success', 'Timesheet deleted successfully');
    }

    public function approve(Timesheet $timesheet)
    {
        
        $this->timesheetService->approve($timesheet);
        return redirect()->route('timesheets.index')->with('success', 'Timesheet approved');
    }

    public function reject(Timesheet $timesheet)
    {
        
        $this->timesheetService->reject($timesheet);
        return redirect()->route('timesheets.index')->with('success', 'Timesheet rejected');
    }
}
