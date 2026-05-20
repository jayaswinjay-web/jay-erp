<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Quote\StoreQuoteRequest;
use App\Http\Requests\Quote\UpdateQuoteRequest;
use App\Models\Quote;
use App\Services\QuoteService;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    use ScopesCompany;

    protected $quoteService;

    public function __construct(QuoteService $quoteService)
    {
        $this->quoteService = $quoteService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $quotes = Quote::where('company_id', $company->id)->paginate(20);
        return view('sales/quotes.index', compact('quotes'));
    }

    public function create()
    {
        
        return view('sales/quotes.create');
    }

    public function store(StoreQuoteRequest $request)
    {
        $company = $this->currentCompany();
        
        $quote = $this->quoteService->create($company, $request->validated());
        return redirect()->route('quotes.index')->with('success', 'Quote created successfully');
    }

    public function show(Quote $quote)
    {
        
        return view('sales/quotes.show', compact('quote'));
    }

    public function edit(Quote $quote)
    {
        
        return view('sales/quotes.edit', compact('quote'));
    }

    public function update(UpdateQuoteRequest $request, Quote $quote)
    {
        
        $this->quoteService->update($quote, $request->validated());
        return redirect()->route('quotes.index')->with('success', 'Quote updated successfully');
    }

    public function destroy(Quote $quote)
    {
        
        $quote->delete();
        return redirect()->route('quotes.index')->with('success', 'Quote deleted successfully');
    }

    public function convertToSalesOrder(Quote $quote)
    {
        
        $salesOrder = $this->quoteService->convertToSalesOrder($quote);
        return redirect()->route('sales-orders.show', $salesOrder)->with('success', 'Quote converted to sales order');
    }
}
