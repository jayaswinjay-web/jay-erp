<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Bill\StoreBillRequest;
use App\Http\Requests\Bill\UpdateBillRequest;
use App\Models\Bill;
use App\Services\BillService;
use Illuminate\Http\Request;

class BillController extends Controller
{
    use ScopesCompany;

    protected $billService;

    public function __construct(BillService $billService)
    {
        $this->billService = $billService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $bills = Bill::where('company_id', $company->id)->paginate(20);
        return view('purchase/bills.index', compact('bills'));
    }

    public function create()
    {
        
        return view('purchase/bills.create');
    }

    public function store(StoreBillRequest $request)
    {
        $company = $this->currentCompany();
        
        $bill = $this->billService->create($company, $request->validated());
        return redirect()->route('bills.index')->with('success', 'Bill created successfully');
    }

    public function show(Bill $bill)
    {
        
        return view('purchase/bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        
        return view('purchase/bills.edit', compact('bill'));
    }

    public function update(UpdateBillRequest $request, Bill $bill)
    {
        
        $this->billService->update($bill, $request->validated());
        return redirect()->route('bills.index')->with('success', 'Bill updated successfully');
    }

    public function destroy(Bill $bill)
    {
        
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted successfully');
    }

    public function approve(Bill $bill)
    {
        
        $this->billService->approve($bill);
        return redirect()->route('bills.index')->with('success', 'Bill approved');
    }

    public function reject(Bill $bill)
    {
        
        $this->billService->reject($bill);
        return redirect()->route('bills.index')->with('success', 'Bill rejected');
    }

    public function threeWayMatching(Bill $bill)
    {
        
        $result = $this->billService->threeWayMatching($bill);
        return view('purchase/bills.three-way-matching', compact('bill', 'result'));
    }
}
