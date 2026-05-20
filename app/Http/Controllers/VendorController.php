<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Vendor\StoreVendorRequest;
use App\Http\Requests\Vendor\UpdateVendorRequest;
use App\Models\Vendor;
use App\Services\VendorService;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use ScopesCompany;

    protected $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $vendors = Vendor::where('company_id', $company->id)->paginate(20);
        return view('purchase/vendors.index', compact('vendors'));
    }

    public function create()
    {
        
        return view('purchase/vendors.create');
    }

    public function store(StoreVendorRequest $request)
    {
        $company = $this->currentCompany();
        
        $vendor = $this->vendorService->create($company, $request->validated());
        return redirect()->route('vendors.index')->with('success', 'Vendor created successfully');
    }

    public function show(Vendor $vendor)
    {
        
        return view('purchase/vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        
        return view('purchase/vendors.edit', compact('vendor'));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        
        $this->vendorService->update($vendor, $request->validated());
        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully');
    }

    public function destroy(Vendor $vendor)
    {
        
        $vendor->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully');
    }
}
