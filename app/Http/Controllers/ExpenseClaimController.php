<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\ExpenseClaim\StoreExpenseClaimRequest;
use App\Http\Requests\ExpenseClaim\UpdateExpenseClaimRequest;
use App\Models\ExpenseClaim;
use App\Services\ExpenseClaimService;
use Illuminate\Http\Request;

class ExpenseClaimController extends Controller
{
    use ScopesCompany;

    protected $expenseClaimService;

    public function __construct(ExpenseClaimService $expenseClaimService)
    {
        $this->expenseClaimService = $expenseClaimService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $claims = ExpenseClaim::where('company_id', $company->id)->paginate(20);
        return view('hr/expense-claims.index', compact('claims'));
    }

    public function create()
    {
        
        return view('hr/expense-claims.create');
    }

    public function store(StoreExpenseClaimRequest $request)
    {
        $company = $this->currentCompany();
        
        $claim = $this->expenseClaimService->create($company, $request->validated());
        return redirect()->route('expense-claims.index')->with('success', 'Expense claim submitted');
    }

    public function show(ExpenseClaim $expenseClaim)
    {
        
        return view('hr/expense-claims.show', compact('expenseClaim'));
    }

    public function edit(ExpenseClaim $expenseClaim)
    {
        
        return view('hr/expense-claims.edit', compact('expenseClaim'));
    }

    public function update(UpdateExpenseClaimRequest $request, ExpenseClaim $expenseClaim)
    {
        
        $this->expenseClaimService->update($expenseClaim, $request->validated());
        return redirect()->route('expense-claims.index')->with('success', 'Expense claim updated');
    }

    public function destroy(ExpenseClaim $expenseClaim)
    {
        
        $expenseClaim->delete();
        return redirect()->route('expense-claims.index')->with('success', 'Expense claim deleted');
    }

    public function approve(ExpenseClaim $expenseClaim)
    {
        
        $this->expenseClaimService->approve($expenseClaim);
        return redirect()->route('expense-claims.index')->with('success', 'Expense claim approved');
    }

    public function reject(ExpenseClaim $expenseClaim)
    {
        
        $this->expenseClaimService->reject($expenseClaim);
        return redirect()->route('expense-claims.index')->with('success', 'Expense claim rejected');
    }
}
