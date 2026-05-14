<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Tax\StoreTaxRequest;
use App\Http\Requests\Tax\UpdateTaxRequest;
use App\Models\Tax;
use App\Services\TaxService;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    use ScopesCompany;

    protected $taxService;

    public function __construct(TaxService $taxService)
    {
        $this->taxService = $taxService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $taxes = Tax::where('company_id', $company->id)->paginate(20);
        return view('finance/taxes.index', compact('taxes'));
    }

    public function create()
    {
        
        return view('finance/taxes.create');
    }

    public function store(StoreTaxRequest $request)
    {
        $company = $this->currentCompany();
        
        $tax = $this->taxService->create($company, $request->validated());
        return redirect()->route('taxes.index')->with('success', 'Tax created successfully');
    }

    public function show(Tax $tax)
    {
        
        return view('finance/taxes.show', compact('tax'));
    }

    public function edit(Tax $tax)
    {
        
        return view('finance/taxes.edit', compact('tax'));
    }

    public function update(UpdateTaxRequest $request, Tax $tax)
    {
        
        $this->taxService->update($tax, $request->validated());
        return redirect()->route('taxes.index')->with('success', 'Tax updated successfully');
    }

    public function destroy(Tax $tax)
    {
        
        $tax->delete();
        return redirect()->route('taxes.index')->with('success', 'Tax deleted successfully');
    }
}
