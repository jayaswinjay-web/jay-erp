<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\SetupWizardService;
use Illuminate\Http\Request;

class SetupWizardController extends Controller
{
    use ScopesCompany;

    protected $setupWizardService;

    public function __construct(SetupWizardService $setupWizardService)
    {
        $this->setupWizardService = $setupWizardService;
    }

    public function index()
    {
        return view('setup-wizard.index');
    }

    public function step1(Request $request)
    {
        $this->setupWizardService->step1($request->all());
        return redirect()->route('setup.step2');
    }

    public function step2(Request $request)
    {
        $this->setupWizardService->step2($request->all());
        return redirect()->route('setup.step3');
    }

    public function step3(Request $request)
    {
        $this->setupWizardService->step3($request->all());
        return redirect()->route('setup.complete');
    }

    public function complete()
    {
        $this->setupWizardService->complete();
        return redirect('/')->with('success', 'Setup completed successfully');
    }
}
