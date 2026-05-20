<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Warehouse\StoreWarehouseRequest;
use App\Http\Requests\Warehouse\UpdateWarehouseRequest;
use App\Models\Warehouse;
use App\Services\WarehouseService;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    use ScopesCompany;

    protected $warehouseService;

    public function __construct(WarehouseService $warehouseService)
    {
        $this->warehouseService = $warehouseService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        // Skip authorization for now
        $warehouses = Warehouse::where('company_id', $company->id)->paginate(20);
        return view('inventory/warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        
        return view('inventory/warehouses.create');
    }

    public function store(StoreWarehouseRequest $request)
    {
        $company = $this->currentCompany();
        
        $warehouse = $this->warehouseService->create($company, $request->validated());
        return redirect()->route('warehouses.index')->with('success', 'Warehouse created successfully');
    }

    public function show(Warehouse $warehouse)
    {
        
        return view('inventory/warehouses.show', compact('warehouse'));
    }

    public function edit(Warehouse $warehouse)
    {
        
        return view('inventory/warehouses.edit', compact('warehouse'));
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse)
    {
        
        $this->warehouseService->update($warehouse, $request->validated());
        return redirect()->route('warehouses.index')->with('success', 'Warehouse updated successfully');
    }

    public function destroy(Warehouse $warehouse)
    {
        
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Warehouse deleted successfully');
    }
}
