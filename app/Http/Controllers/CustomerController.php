<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use ScopesCompany;

    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $customers = Customer::where('company_id', $company->id)->paginate(20);
        return view('sales/customers.index', compact('customers'));
    }

    public function create()
    {
        
        return view('sales/customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $company = $this->currentCompany();
        
        $customer = $this->customerService->create($company, $request->validated());
        return redirect()->route('customers.index')->with('success', 'Customer created successfully');
    }

    public function show(Customer $customer)
    {
        
        return view('sales/customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        
        return view('sales/customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        
        $this->customerService->update($customer, $request->validated());
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully');
    }

    public function transactions(Customer $customer)
    {
        
        $transactions = $this->customerService->getTransactions($customer);
        return view('sales/customers.transactions', compact('customer', 'transactions'));
    }

    public function portalLink(Customer $customer)
    {
        
        $link = $this->customerService->generatePortalLink($customer);
        return redirect($link);
    }
}
