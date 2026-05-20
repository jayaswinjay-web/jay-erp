<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\PayrollRun\StorePayrollRunRequest;
use App\Http\Requests\PayrollRun\UpdatePayrollRunRequest;
use App\Models\PayrollRun;
use App\Services\PayrollRunService;
use Illuminate\Http\Request;

class PayrollRunController extends Controller
{
    use ScopesCompany;

    protected $payrollRunService;

    public function __construct(PayrollRunService $payrollRunService)
    {
        $this->payrollRunService = $payrollRunService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $payrollRuns = PayrollRun::where('company_id', $company->id)->paginate(20);
        return view('hr/payroll.index', compact('payrollRuns'));
    }

    public function create()
    {
        
        return view('hr/payroll.create');
    }

    public function store(StorePayrollRunRequest $request)
    {
        $company = $this->currentCompany();
        
        $payrollRun = $this->payrollRunService->create($company, $request->validated());
        return redirect()->route('payroll-runs.index')->with('success', 'Payroll run created successfully');
    }

    public function show(PayrollRun $payrollRun)
    {
        
        return view('hr/payroll.show', compact('payrollRun'));
    }

    public function edit(PayrollRun $payrollRun)
    {
        
        return view('hr/payroll.edit', compact('payrollRun'));
    }

    public function update(UpdatePayrollRunRequest $request, PayrollRun $payrollRun)
    {
        
        $this->payrollRunService->update($payrollRun, $request->validated());
        return redirect()->route('payroll-runs.index')->with('success', 'Payroll run updated successfully');
    }

    public function destroy(PayrollRun $payrollRun)
    {
        
        $payrollRun->delete();
        return redirect()->route('payroll-runs.index')->with('success', 'Payroll run deleted successfully');
    }

    public function process(PayrollRun $payrollRun)
    {
        
        $this->payrollRunService->process($payrollRun);
        return redirect()->route('payroll-runs.show', $payrollRun)->with('success', 'Payroll processed');
    }

    public function generatePayslips(PayrollRun $payrollRun)
    {
        
        $this->payrollRunService->generatePayslips($payrollRun);
        return redirect()->route('payroll-runs.show', $payrollRun)->with('success', 'Payslips generated');
    }

    public function bankTransferFile(PayrollRun $payrollRun)
    {
        
        return $this->payrollRunService->generateBankTransferFile($payrollRun);
    }
}
