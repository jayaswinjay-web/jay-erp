<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ScopesCompany;

    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        
        $reports = $this->reportService->getAvailableReports();
        return view('reports.index', compact('reports'));
    }

    public function generate(Request $request)
    {
        $company = $this->currentCompany();
        
        $data = $this->reportService->generate($company, $request->all());
        return view('reports.view', compact('data'));
    }

    public function exportPdf(Request $request)
    {
        $company = $this->currentCompany();
        
        return $this->reportService->exportPdf($company, $request->all());
    }

    public function exportExcel(Request $request)
    {
        $company = $this->currentCompany();
        
        return $this->reportService->exportExcel($company, $request->all());
    }
}
