<?php

namespace App\Console\Commands;

use App\Services\DashboardService;
use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\DashboardReportMail;

class SendDashboardReports extends Command
{
    protected $signature = 'dashboard:send-reports';
    protected $description = 'Send scheduled dashboard reports to users';

    public function handle()
    {
        $this->info('Starting dashboard report generation...');

        $companies = Company::where('status', 'active')->get();
        $sentCount = 0;

        foreach ($companies as $company) {
            $users = User::role('Super Admin')->get();

            foreach ($users as $user) {
                try {
                    $dashboardService = app(DashboardService::class);
                    $kpis = $dashboardService->getKpis($company);
                    
                    // Send email
                    Mail::to($user->email)->send(new DashboardReportMail($user, $company, $kpis));
                    
                    $sentCount++;
                    $this->info("Sent report to {$user->email} for {$company->name}");
                } catch (\Exception $e) {
                    $this->error("Failed to send to {$user->email}: {$e->getMessage()}");
                }
            }
        }

        $this->info("Completed! Sent {$sentCount} reports.");
    }
}
