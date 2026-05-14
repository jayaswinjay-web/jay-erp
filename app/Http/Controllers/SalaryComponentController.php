<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\SalaryComponent\StoreSalaryComponentRequest;
use App\Http\Requests\SalaryComponent\UpdateSalaryComponentRequest;
use App\Models\SalaryComponent;
use App\Services\SalaryComponentService;
use Illuminate\Http\Request;

class SalaryComponentController extends Controller
{
    use ScopesCompany;

    protected $salaryComponentService;

    public function __construct(SalaryComponentService $salaryComponentService)
    {
        $this->salaryComponentService = $salaryComponentService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $components = SalaryComponent::where('company_id', $company->id)->paginate(20);
        return view('hr/salary-components.index', compact('components'));
    }

    public function create()
    {
        
        return view('hr/salary-components.create');
    }

    public function store(StoreSalaryComponentRequest $request)
    {
        $company = $this->currentCompany();
        
        $component = $this->salaryComponentService->create($company, $request->validated());
        return redirect()->route('salary-components.index')->with('success', 'Salary component created successfully');
    }

    public function show(SalaryComponent $salaryComponent)
    {
        
        return view('hr/salary-components.show', compact('salaryComponent'));
    }

    public function edit(SalaryComponent $salaryComponent)
    {
        
        return view('hr/salary-components.edit', compact('salaryComponent'));
    }

    public function update(UpdateSalaryComponentRequest $request, SalaryComponent $salaryComponent)
    {
        
        $this->salaryComponentService->update($salaryComponent, $request->validated());
        return redirect()->route('salary-components.index')->with('success', 'Salary component updated successfully');
    }

    public function destroy(SalaryComponent $salaryComponent)
    {
        
        $salaryComponent->delete();
        return redirect()->route('salary-components.index')->with('success', 'Salary component deleted successfully');
    }
}
