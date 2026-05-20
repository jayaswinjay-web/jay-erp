<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\WorkCenter\StoreWorkCenterRequest;
use App\Http\Requests\WorkCenter\UpdateWorkCenterRequest;
use App\Models\WorkCenter;
use App\Services\WorkCenterService;
use Illuminate\Http\Request;

class WorkCenterController extends Controller
{
    use ScopesCompany;

    protected $workCenterService;

    public function __construct(WorkCenterService $workCenterService)
    {
        $this->workCenterService = $workCenterService;
    }

    public function index()
    {
        return view('manufacturing/work-centers.index');
    }

    public function create()
    {
        
        return view('manufacturing/work-centers.create');
    }

    public function store(StoreWorkCenterRequest $request)
    {
        $company = $this->currentCompany();
        
        $workCenter = $this->workCenterService->create($company, $request->validated());
        return redirect()->route('work-centers.index')->with('success', 'Work center created successfully');
    }

    public function show(WorkCenter $workCenter)
    {
        
        return view('manufacturing/work-centers.show', compact('workCenter'));
    }

    public function edit(WorkCenter $workCenter)
    {
        
        return view('manufacturing/work-centers.edit', compact('workCenter'));
    }

    public function update(UpdateWorkCenterRequest $request, WorkCenter $workCenter)
    {
        
        $this->workCenterService->update($workCenter, $request->validated());
        return redirect()->route('work-centers.index')->with('success', 'Work center updated successfully');
    }

    public function destroy(WorkCenter $workCenter)
    {
        
        $workCenter->delete();
        return redirect()->route('work-centers.index')->with('success', 'Work center deleted successfully');
    }
}
