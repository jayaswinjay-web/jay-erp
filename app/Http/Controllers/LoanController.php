<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Loan\StoreLoanRequest;
use App\Http\Requests\Loan\UpdateLoanRequest;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    use ScopesCompany;

    protected $loanService;

    public function __construct(LoanService $loanService)
    {
        $this->loanService = $loanService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $loans = Loan::where('company_id', $company->id)->paginate(20);
        return view('hr/loans.index', compact('loans'));
    }

    public function create()
    {
        
        return view('hr/loans.create');
    }

    public function store(StoreLoanRequest $request)
    {
        $company = $this->currentCompany();
        
        $loan = $this->loanService->create($company, $request->validated());
        return redirect()->route('loans.index')->with('success', 'Loan created successfully');
    }

    public function show(Loan $loan)
    {
        
        return view('hr/loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        
        return view('hr/loans.edit', compact('loan'));
    }

    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        
        $this->loanService->update($loan, $request->validated());
        return redirect()->route('loans.index')->with('success', 'Loan updated successfully');
    }

    public function destroy(Loan $loan)
    {
        
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Loan deleted successfully');
    }

    public function approve(Loan $loan)
    {
        
        $this->loanService->approve($loan);
        return redirect()->route('loans.index')->with('success', 'Loan approved');
    }

    public function reject(Loan $loan)
    {
        
        $this->loanService->reject($loan);
        return redirect()->route('loans.index')->with('success', 'Loan rejected');
    }
}
