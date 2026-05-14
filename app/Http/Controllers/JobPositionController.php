<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\JobPosition\StoreJobPositionRequest;
use App\Http\Requests\JobPosition\UpdateJobPositionRequest;
use App\Models\JobPosition;
use App\Services\JobPositionService;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    use ScopesCompany;

    protected $jobPositionService;

    public function __construct(JobPositionService $jobPositionService)
    {
        $this->jobPositionService = $jobPositionService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $positions = JobPosition::where('company_id', $company->id)->paginate(20);
        return view('hr.job-positions.index', compact('positions'));
    }

    public function create()
    {
        
        return view('hr.job-positions.create');
    }

    public function store(StoreJobPositionRequest $request)
    {
        $company = $this->currentCompany();
        
        $position = $this->jobPositionService->create($company, $request->validated());
        return redirect()->route('job-positions.index')->with('success', 'Job position created successfully');
    }

    public function show(JobPosition $jobPosition)
    {
        
        return view('hr.job-positions.show', compact('jobPosition'));
    }

    public function edit(JobPosition $jobPosition)
    {
        
        return view('hr.job-positions.edit', compact('jobPosition'));
    }

    public function update(UpdateJobPositionRequest $request, JobPosition $jobPosition)
    {
        
        $this->jobPositionService->update($jobPosition, $request->validated());
        return redirect()->route('job-positions.index')->with('success', 'Job position updated successfully');
    }

    public function destroy(JobPosition $jobPosition)
    {
        
        $jobPosition->delete();
        return redirect()->route('job-positions.index')->with('success', 'Job position deleted successfully');
    }

    public function careersPage()
    {
        $company = $this->currentCompany();
        $positions = JobPosition::where('company_id', $company->id)->where('is_published', true)->get();
        return view('careers.index', compact('positions'));
    }
}
