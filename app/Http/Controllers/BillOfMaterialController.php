<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\BillOfMaterial\StoreBillOfMaterialRequest;
use App\Http\Requests\BillOfMaterial\UpdateBillOfMaterialRequest;
use App\Models\BillOfMaterial;
use App\Services\BillOfMaterialService;
use Illuminate\Http\Request;

class BillOfMaterialController extends Controller
{
    use ScopesCompany;

    protected $billOfMaterialService;

    public function __construct(BillOfMaterialService $billOfMaterialService)
    {
        $this->billOfMaterialService = $billOfMaterialService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $billOfMaterials = BillOfMaterial::where('company_id', $company->id)->paginate(20);
        return view('manufacturing/bill-of-materials.index', compact('billOfMaterials'));
    }

    public function create()
    {
        
        return view('manufacturing/bom.create');
    }

    public function store(StoreBillOfMaterialRequest $request)
    {
        $company = $this->currentCompany();
        
        $bom = $this->billOfMaterialService->create($company, $request->validated());
        return redirect()->route('bill-of-materials.index')->with('success', 'BOM created successfully');
    }

    public function show(BillOfMaterial $billOfMaterial)
    {
        
        return view('manufacturing/bom.show', compact('billOfMaterial'));
    }

    public function edit(BillOfMaterial $billOfMaterial)
    {
        
        return view('manufacturing/bom.edit', compact('billOfMaterial'));
    }

    public function update(UpdateBillOfMaterialRequest $request, BillOfMaterial $billOfMaterial)
    {
        
        $this->billOfMaterialService->update($billOfMaterial, $request->validated());
        return redirect()->route('bill-of-materials.index')->with('success', 'BOM updated successfully');
    }

    public function destroy(BillOfMaterial $billOfMaterial)
    {
        
        $billOfMaterial->delete();
        return redirect()->route('bill-of-materials.index')->with('success', 'BOM deleted successfully');
    }
}
