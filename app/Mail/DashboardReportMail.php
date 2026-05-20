<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;

class DashboardReportMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public $user;
    public $company;
    public $kpis;

    public function __construct(User $user, Company $company, array $kpis)
    {
        $this->user = $user;
        $this->company = $company;
        $this->kpis = $kpis;
    }

    public function build()
    {
        return $this->subject('Dashboard Report - ' . $this->company->name)
                    ->view('emails.dashboard-report')
                    ->with([
                        'user' => $this->user,
                        'company' => $this->company,
                        'kpis' => $this->kpis,
                    ]);
    }
}
