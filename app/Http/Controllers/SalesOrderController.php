<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\SalesOrder\StoreSalesOrderRequest;
use App\Http\Requests\SalesOrder\UpdateSalesOrderRequest;
use App\Models\SalesOrder;
use App\Services\SalesOrderService;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    use ScopesCompany;

    protected $salesOrderService;

    public function __construct(SalesOrderService $salesOrderService)
    {
        $this->salesOrderService = $salesOrderService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $salesOrders = SalesOrder::where('company_id', $company->id)->paginate(20);
        return view('sales/sales-orders.index', compact('salesOrders'));
    }

    public function create()
    {
        
        return view('sales/sales-orders.create');
    }

    public function store(StoreSalesOrderRequest $request)
    {
        $company = $this->currentCompany();
        
        $salesOrder = $this->salesOrderService->create($company, $request->validated());
        return redirect()->route('sales-orders.index')->with('success', 'Sales order created successfully');
    }

    public function show(SalesOrder $salesOrder)
    {
        
        return view('sales/sales-orders.show', compact('salesOrder'));
    }

    public function edit(SalesOrder $salesOrder)
    {
        
        return view('sales/sales-orders.edit', compact('salesOrder'));
    }

    public function update(UpdateSalesOrderRequest $request, SalesOrder $salesOrder)
    {
        
        $this->salesOrderService->update($salesOrder, $request->validated());
        return redirect()->route('sales-orders.index')->with('success', 'Sales order updated successfully');
    }

    public function destroy(SalesOrder $salesOrder)
    {
        
        $salesOrder->delete();
        return redirect()->route('sales-orders.index')->with('success', 'Sales order deleted successfully');
    }

    public function convertToInvoice(SalesOrder $salesOrder)
    {
        
        $invoice = $this->salesOrderService->convertToInvoice($salesOrder);
        return redirect()->route('invoices.show', $invoice)->with('success', 'Sales order converted to invoice');
    }
}
