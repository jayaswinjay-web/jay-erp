<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Lead\StoreLeadRequest;
use App\Http\Requests\Lead\UpdateLeadRequest;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    use ScopesCompany;

    protected $leadService;

    public function __construct(LeadService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $leads = Lead::where('company_id', $company->id)->paginate(20);
        return view('sales/leads.index', compact('leads'));
    }

    public function create()
    {
        
        return view('sales/leads.create');
    }

    public function store(StoreLeadRequest $request)
    {
        $company = $this->currentCompany();
        
        $lead = $this->leadService->create($company, $request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead created successfully');
    }

    public function show(Lead $lead)
    {
        
        return view('sales/leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        
        return view('sales/leads.edit', compact('lead'));
    }

    public function update(UpdateLeadRequest $request, Lead $lead)
    {
        
        $this->leadService->update($lead, $request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead updated successfully');
    }

    public function destroy(Lead $lead)
    {
        
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully');
    }

    public function kanban()
    {
        $company = $this->currentCompany();
        
        $leads = Lead::where('company_id', $company->id)->get();
        return view('sales/leads.kanban', compact('leads'));
    }

    public function convertToCustomer(Lead $lead)
    {
        
        $customer = $this->leadService->convertToCustomer($lead);
        return redirect()->route('customers.show', $customer)->with('success', 'Lead converted to customer');
    }
}
