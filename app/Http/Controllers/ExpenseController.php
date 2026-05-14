<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    use ScopesCompany;

    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $expenses = Expense::where('company_id', $company->id)->paginate(20);
        return view('purchase/expenses.index', compact('expenses'));
    }

    public function create()
    {
        
        return view('purchase/expenses.create');
    }

    public function store(StoreExpenseRequest $request)
    {
        $company = $this->currentCompany();
        
        $expense = $this->expenseService->create($company, $request->validated());
        return redirect()->route('expenses.index')->with('success', 'Expense created successfully');
    }

    public function show(Expense $expense)
    {
        
        return view('purchase/expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        
        return view('purchase/expenses.edit', compact('expense'));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        
        $this->expenseService->update($expense, $request->validated());
        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully');
    }

    public function destroy(Expense $expense)
    {
        
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully');
    }

    public function approve(Expense $expense)
    {
        
        $this->expenseService->approve($expense);
        return redirect()->route('expenses.index')->with('success', 'Expense approved');
    }

    public function reject(Expense $expense)
    {
        
        $this->expenseService->reject($expense);
        return redirect()->route('expenses.index')->with('success', 'Expense rejected');
    }
}
