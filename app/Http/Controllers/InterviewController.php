<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Interview\StoreInterviewRequest;
use App\Http\Requests\Interview\UpdateInterviewRequest;
use App\Models\Interview;
use App\Services\InterviewService;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    use ScopesCompany;

    protected $interviewService;

    public function __construct(InterviewService $interviewService)
    {
        $this->interviewService = $interviewService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $interviews = Interview::where('company_id', $company->id)->paginate(20);
        return view('hr.interviews.index', compact('interviews'));
    }

    public function create()
    {
        
        return view('hr.interviews.create');
    }

    public function store(StoreInterviewRequest $request)
    {
        $company = $this->currentCompany();
        
        $interview = $this->interviewService->create($company, $request->validated());
        return redirect()->route('interviews.index')->with('success', 'Interview scheduled successfully');
    }

    public function show(Interview $interview)
    {
        
        return view('hr.interviews.show', compact('interview'));
    }

    public function edit(Interview $interview)
    {
        
        return view('hr.interviews.edit', compact('interview'));
    }

    public function update(UpdateInterviewRequest $request, Interview $interview)
    {
        
        $this->interviewService->update($interview, $request->validated());
        return redirect()->route('interviews.index')->with('success', 'Interview updated successfully');
    }

    public function destroy(Interview $interview)
    {
        
        $interview->delete();
        return redirect()->route('interviews.index')->with('success', 'Interview deleted successfully');
    }
}
