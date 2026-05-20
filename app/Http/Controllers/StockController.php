<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockController extends Controller
{
    use ScopesCompany;

    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $stocks = \App\Models\Stock::where('company_id', $company->id)->paginate(20);
        return view('inventory/stock.index', compact('stocks'));
    }

    public function receive(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->stockService->receive($company, $request->all());
        return redirect()->route('stocks.index')->with('success', 'Stock received');
    }

    public function issue(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->stockService->issue($company, $request->all());
        return redirect()->route('stocks.index')->with('success', 'Stock issued');
    }

    public function transfer(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->stockService->transfer($company, $request->all());
        return redirect()->route('stocks.index')->with('success', 'Stock transferred');
    }

    public function adjust(Request $request)
    {
        $company = $this->currentCompany();
        
        $this->stockService->adjust($company, $request->all());
        return redirect()->route('stocks.index')->with('success', 'Stock adjusted');
    }
}
