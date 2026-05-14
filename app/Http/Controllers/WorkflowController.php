<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Workflow\StoreWorkflowRequest;
use App\Http\Requests\Workflow\UpdateWorkflowRequest;
use App\Models\Workflow;
use App\Services\WorkflowService;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    use ScopesCompany;

    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $workflows = Workflow::where('company_id', $company->id)->paginate(20);
        return view('settings/workflows.index', compact('workflows'));
    }

    public function create()
    {
        
        return view('settings/workflows.create');
    }

    public function store(StoreWorkflowRequest $request)
    {
        $company = $this->currentCompany();
        
        $workflow = $this->workflowService->create($company, $request->validated());
        return redirect()->route('workflows.index')->with('success', 'Workflow created successfully');
    }

    public function show(Workflow $workflow)
    {
        
        return view('settings/workflows.show', compact('workflow'));
    }

    public function edit(Workflow $workflow)
    {
        
        return view('settings/workflows.edit', compact('workflow'));
    }

    public function update(UpdateWorkflowRequest $request, Workflow $workflow)
    {
        
        $this->workflowService->update($workflow, $request->validated());
        return redirect()->route('workflows.index')->with('success', 'Workflow updated successfully');
    }

    public function destroy(Workflow $workflow)
    {
        
        $workflow->delete();
        return redirect()->route('workflows.index')->with('success', 'Workflow deleted successfully');
    }
}
