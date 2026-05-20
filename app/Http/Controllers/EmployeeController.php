<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    use ScopesCompany;

    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $employees = Employee::where('company_id', $company->id)->paginate(20);
        return view('hr/employees.index', compact('employees'));
    }

    public function create()
    {
        
        return view('hr/employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        $company = $this->currentCompany();
        
        $employee = $this->employeeService->create($company, $request->validated());
        return redirect()->route('employees.index')->with('success', 'Employee created successfully');
    }

    public function show(Employee $employee)
    {
        
        return view('hr/employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        
        return view('hr/employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        
        $this->employeeService->update($employee, $request->validated());
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully');
    }

    public function destroy(Employee $employee)
    {
        
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }

    public function orgChart()
    {
        $company = $this->currentCompany();
        
        $orgChart = $this->employeeService->getOrgChart($company);
        return view('hr/employees.org-chart', compact('orgChart'));
    }
}
