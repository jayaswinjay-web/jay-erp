<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Department\StoreDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    use ScopesCompany;

    protected $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $departments = Department::where('company_id', $company->id)->paginate(20);
        return view('hr/departments.index', compact('departments'));
    }

    public function create()
    {
        
        return view('hr/departments.create');
    }

    public function store(StoreDepartmentRequest $request)
    {
        $company = $this->currentCompany();
        
        $department = $this->departmentService->create($company, $request->validated());
        return redirect()->route('departments.index')->with('success', 'Department created successfully');
    }

    public function show(Department $department)
    {
        
        return view('hr/departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        
        return view('hr/departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        
        $this->departmentService->update($department, $request->validated());
        return redirect()->route('departments.index')->with('success', 'Department updated successfully');
    }

    public function destroy(Department $department)
    {
        
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully');
    }
}
