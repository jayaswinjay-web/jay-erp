<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Budget\StoreBudgetRequest;
use App\Http\Requests\Budget\UpdateBudgetRequest;
use App\Models\Budget;
use App\Services\BudgetService;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    use ScopesCompany;

    protected $budgetService;

    public function __construct(BudgetService $budgetService)
    {
        $this->budgetService = $budgetService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $budgets = Budget::where('company_id', $company->id)->paginate(20);
        return view('finance/budgets.index', compact('budgets'));
    }

    public function create()
    {
        
        return view('finance/budgets.create');
    }

    public function store(StoreBudgetRequest $request)
    {
        $company = $this->currentCompany();
        
        $budget = $this->budgetService->create($company, $request->validated());
        return redirect()->route('budgets.index')->with('success', 'Budget created successfully');
    }

    public function show(Budget $budget)
    {
        
        return view('finance/budgets.show', compact('budget'));
    }

    public function edit(Budget $budget)
    {
        
        return view('finance/budgets.edit', compact('budget'));
    }

    public function update(UpdateBudgetRequest $request, Budget $budget)
    {
        
        $this->budgetService->update($budget, $request->validated());
        return redirect()->route('budgets.index')->with('success', 'Budget updated successfully');
    }

    public function destroy(Budget $budget)
    {
        
        $budget->delete();
        return redirect()->route('budgets.index')->with('success', 'Budget deleted successfully');
    }
}
