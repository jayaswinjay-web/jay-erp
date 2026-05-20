<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\ChartOfAccount\StoreChartOfAccountRequest;
use App\Http\Requests\ChartOfAccount\UpdateChartOfAccountRequest;
use App\Models\ChartOfAccount;
use App\Services\ChartOfAccountService;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    use ScopesCompany;

    protected $chartOfAccountService;

    public function __construct(ChartOfAccountService $chartOfAccountService)
    {
        $this->chartOfAccountService = $chartOfAccountService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $accounts = ChartOfAccount::where('company_id', $company->id)->whereNull('parent_id')->with('children')->get();
        return view('finance/chart-of-accounts.index', compact('accounts'));
    }

    public function create()
    {
        
        return view('finance/chart-of-accounts.create');
    }

    public function store(StoreChartOfAccountRequest $request)
    {
        $company = $this->currentCompany();
        
        $account = $this->chartOfAccountService->create($company, $request->validated());
        return redirect()->route('chart-of-accounts.index')->with('success', 'Account created successfully');
    }

    public function show(ChartOfAccount $chartOfAccount)
    {
        
        return view('finance/chart-of-accounts.show', compact('chartOfAccount'));
    }

    public function edit(ChartOfAccount $chartOfAccount)
    {
        
        return view('finance/chart-of-accounts.edit', compact('chartOfAccount'));
    }

    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        
        $this->chartOfAccountService->update($chartOfAccount, $request->validated());
        return redirect()->route('chart-of-accounts.index')->with('success', 'Account updated successfully');
    }

    public function destroy(ChartOfAccount $chartOfAccount)
    {
        
        $chartOfAccount->delete();
        return redirect()->route('chart-of-accounts.index')->with('success', 'Account deleted successfully');
    }
}
