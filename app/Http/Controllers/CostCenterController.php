<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\CostCenter\StoreCostCenterRequest;
use App\Http\Requests\CostCenter\UpdateCostCenterRequest;
use App\Models\CostCenter;
use App\Services\CostCenterService;
use Illuminate\Http\Request;

class CostCenterController extends Controller
{
    use ScopesCompany;

    protected $costCenterService;

    public function __construct(CostCenterService $costCenterService)
    {
        $this->costCenterService = $costCenterService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $costCenters = CostCenter::where('company_id', $company->id)->paginate(20);
        return view('finance/cost-centers.index', compact('costCenters'));
    }

    public function create()
    {
        
        return view('finance/cost-centers.create');
    }

    public function store(StoreCostCenterRequest $request)
    {
        $company = $this->currentCompany();
        
        $costCenter = $this->costCenterService->create($company, $request->validated());
        return redirect()->route('cost-centers.index')->with('success', 'Cost center created successfully');
    }

    public function show(CostCenter $costCenter)
    {
        
        return view('finance/cost-centers.show', compact('costCenter'));
    }

    public function edit(CostCenter $costCenter)
    {
        
        return view('finance/cost-centers.edit', compact('costCenter'));
    }

    public function update(UpdateCostCenterRequest $request, CostCenter $costCenter)
    {
        
        $this->costCenterService->update($costCenter, $request->validated());
        return redirect()->route('cost-centers.index')->with('success', 'Cost center updated successfully');
    }

    public function destroy(CostCenter $costCenter)
    {
        
        $costCenter->delete();
        return redirect()->route('cost-centers.index')->with('success', 'Cost center deleted successfully');
    }
}
