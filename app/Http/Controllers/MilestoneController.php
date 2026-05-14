<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Milestone\StoreMilestoneRequest;
use App\Http\Requests\Milestone\UpdateMilestoneRequest;
use App\Models\Milestone;
use App\Services\MilestoneService;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    use ScopesCompany;

    protected $milestoneService;

    public function __construct(MilestoneService $milestoneService)
    {
        $this->milestoneService = $milestoneService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $milestones = Milestone::where('company_id', $company->id)->paginate(20);
        return view('projects/milestones.index', compact('milestones'));
    }

    public function create()
    {
        
        return view('projects/milestones.create');
    }

    public function store(StoreMilestoneRequest $request)
    {
        $company = $this->currentCompany();
        
        $milestone = $this->milestoneService->create($company, $request->validated());
        return redirect()->route('milestones.index')->with('success', 'Milestone created successfully');
    }

    public function show(Milestone $milestone)
    {
        
        return view('projects/milestones.show', compact('milestone'));
    }

    public function edit(Milestone $milestone)
    {
        
        return view('projects/milestones.edit', compact('milestone'));
    }

    public function update(UpdateMilestoneRequest $request, Milestone $milestone)
    {
        
        $this->milestoneService->update($milestone, $request->validated());
        return redirect()->route('milestones.index')->with('success', 'Milestone updated successfully');
    }

    public function destroy(Milestone $milestone)
    {
        
        $milestone->delete();
        return redirect()->route('milestones.index')->with('success', 'Milestone deleted successfully');
    }
}
