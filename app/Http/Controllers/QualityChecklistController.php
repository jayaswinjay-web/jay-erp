<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\QualityChecklist\StoreQualityChecklistRequest;
use App\Http\Requests\QualityChecklist\UpdateQualityChecklistRequest;
use App\Models\QualityChecklist;
use App\Services\QualityChecklistService;
use Illuminate\Http\Request;

class QualityChecklistController extends Controller
{
    use ScopesCompany;

    protected $qualityChecklistService;

    public function __construct(QualityChecklistService $qualityChecklistService)
    {
        $this->qualityChecklistService = $qualityChecklistService;
    }

    public function index()
    {
        return view('manufacturing/quality-checklists.index');
    }

    public function create()
    {
        
        return view('manufacturing/quality-checklists.create');
    }

    public function store(StoreQualityChecklistRequest $request)
    {
        $company = $this->currentCompany();
        
        $checklist = $this->qualityChecklistService->create($company, $request->validated());
        return redirect()->route('quality-checklists.index')->with('success', 'Checklist created successfully');
    }

    public function show(QualityChecklist $qualityChecklist)
    {
        
        return view('manufacturing/quality-checklists.show', compact('qualityChecklist'));
    }

    public function edit(QualityChecklist $qualityChecklist)
    {
        
        return view('manufacturing/quality-checklists.edit', compact('qualityChecklist'));
    }

    public function update(UpdateQualityChecklistRequest $request, QualityChecklist $qualityChecklist)
    {
        
        $this->qualityChecklistService->update($qualityChecklist, $request->validated());
        return redirect()->route('quality-checklists.index')->with('success', 'Checklist updated successfully');
    }

    public function destroy(QualityChecklist $qualityChecklist)
    {
        
        $qualityChecklist->delete();
        return redirect()->route('quality-checklists.index')->with('success', 'Checklist deleted successfully');
    }
}
