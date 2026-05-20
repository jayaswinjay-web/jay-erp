<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\BankAccount\StoreBankAccountRequest;
use App\Http\Requests\BankAccount\UpdateBankAccountRequest;
use App\Models\BankAccount;
use App\Services\BankAccountService;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    use ScopesCompany;

    protected $bankAccountService;

    public function __construct(BankAccountService $bankAccountService)
    {
        $this->bankAccountService = $bankAccountService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $bankAccounts = BankAccount::where('company_id', $company->id)->paginate(20);
        return view('finance/bank-accounts.index', compact('bankAccounts'));
    }

    public function create()
    {
        
        return view('finance/bank-accounts.create');
    }

    public function store(StoreBankAccountRequest $request)
    {
        $company = $this->currentCompany();
        
        $account = $this->bankAccountService->create($company, $request->validated());
        return redirect()->route('bank-accounts.index')->with('success', 'Bank account created successfully');
    }

    public function show(BankAccount $bankAccount)
    {
        
        return view('finance/bank-accounts.show', compact('bankAccount'));
    }

    public function edit(BankAccount $bankAccount)
    {
        
        return view('finance/bank-accounts.edit', compact('bankAccount'));
    }

    public function update(UpdateBankAccountRequest $request, BankAccount $bankAccount)
    {
        
        $this->bankAccountService->update($bankAccount, $request->validated());
        return redirect()->route('bank-accounts.index')->with('success', 'Bank account updated successfully');
    }

    public function destroy(BankAccount $bankAccount)
    {
        
        $bankAccount->delete();
        return redirect()->route('bank-accounts.index')->with('success', 'Bank account deleted successfully');
    }

    public function reconcile(BankAccount $bankAccount)
    {
        
        $this->bankAccountService->reconcile($bankAccount);
        return redirect()->route('bank-accounts.show', $bankAccount)->with('success', 'Bank account reconciled');
    }
}
