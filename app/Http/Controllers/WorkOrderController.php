<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\WorkOrder\StoreWorkOrderRequest;
use App\Http\Requests\WorkOrder\UpdateWorkOrderRequest;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    use ScopesCompany;

    protected $workOrderService;

    public function __construct(WorkOrderService $workOrderService)
    {
        $this->workOrderService = $workOrderService;
    }

    public function index()
    {
        return view('manufacturing/work-orders.index');
    }

    public function create()
    {
        
        return view('manufacturing/work-orders.create');
    }

    public function store(StoreWorkOrderRequest $request)
    {
        $company = $this->currentCompany();
        
        $workOrder = $this->workOrderService->create($company, $request->validated());
        return redirect()->route('work-orders.index')->with('success', 'Work order created successfully');
    }

    public function show(WorkOrder $workOrder)
    {
        
        return view('manufacturing/work-orders.show', compact('workOrder'));
    }

    public function edit(WorkOrder $workOrder)
    {
        
        return view('manufacturing/work-orders.edit', compact('workOrder'));
    }

    public function update(UpdateWorkOrderRequest $request, WorkOrder $workOrder)
    {
        
        $this->workOrderService->update($workOrder, $request->validated());
        return redirect()->route('work-orders.index')->with('success', 'Work order updated successfully');
    }

    public function destroy(WorkOrder $workOrder)
    {
        
        $workOrder->delete();
        return redirect()->route('work-orders.index')->with('success', 'Work order deleted successfully');
    }

    public function startProduction(WorkOrder $workOrder)
    {
        
        $this->workOrderService->startProduction($workOrder);
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Production started');
    }

    public function completeProduction(WorkOrder $workOrder)
    {
        
        $this->workOrderService->completeProduction($workOrder);
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Production completed');
    }

    public function qualityCheck(WorkOrder $workOrder)
    {
        
        $this->workOrderService->qualityCheck($workOrder);
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Quality check passed');
    }
}
