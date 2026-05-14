<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Applicant\StoreApplicantRequest;
use App\Http\Requests\Applicant\UpdateApplicantRequest;
use App\Models\Applicant;
use App\Services\ApplicantService;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    use ScopesCompany;

    protected $applicantService;

    public function __construct(ApplicantService $applicantService)
    {
        $this->applicantService = $applicantService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $applicants = Applicant::where('company_id', $company->id)->paginate(20);
        return view('hr.applicants.index', compact('applicants'));
    }

    public function create()
    {
        
        return view('hr.applicants.create');
    }

    public function store(StoreApplicantRequest $request)
    {
        $company = $this->currentCompany();
        
        $applicant = $this->applicantService->create($company, $request->validated());
        return redirect()->route('applicants.index')->with('success', 'Applicant added successfully');
    }

    public function show(Applicant $applicant)
    {
        
        return view('hr.applicants.show', compact('applicant'));
    }

    public function edit(Applicant $applicant)
    {
        
        return view('hr.applicants.edit', compact('applicant'));
    }

    public function update(UpdateApplicantRequest $request, Applicant $applicant)
    {
        
        $this->applicantService->update($applicant, $request->validated());
        return redirect()->route('applicants.index')->with('success', 'Applicant updated successfully');
    }

    public function destroy(Applicant $applicant)
    {
        
        $applicant->delete();
        return redirect()->route('applicants.index')->with('success', 'Applicant deleted successfully');
    }

    public function kanban()
    {
        $company = $this->currentCompany();
        
        $applicants = Applicant::where('company_id', $company->id)->get();
        return view('hr.applicants.kanban', compact('applicants'));
    }

    public function scheduleInterview(Applicant $applicant)
    {
        
        $this->applicantService->scheduleInterview($applicant, request()->all());
        return redirect()->route('applicants.show', $applicant)->with('success', 'Interview scheduled');
    }

    public function sendOffer(Applicant $applicant)
    {
        
        $this->applicantService->sendOffer($applicant);
        return redirect()->route('applicants.show', $applicant)->with('success', 'Offer sent');
    }
}
