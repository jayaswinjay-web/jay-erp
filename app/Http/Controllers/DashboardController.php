<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ScopesCompany;

    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $kpis = $this->dashboardService->getKpis($company);
        $charts = $this->dashboardService->getChartsData($company);
        $recentActivity = $this->dashboardService->getRecentActivity($company);
        $upcomingEvents = $this->dashboardService->getUpcomingEvents($company);
        return view('dashboard.index', compact('kpis', 'charts', 'recentActivity', 'upcomingEvents'));
    }
}
