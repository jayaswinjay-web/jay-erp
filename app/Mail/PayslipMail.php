<?php

namespace App\Mail;

use App\Models\PayrollRun;
use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PayslipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payrollRun;
    public $employee;
    public $payslip;
    public $company;

    public function __construct(PayrollRun $payrollRun, Employee $employee, $payslip)
    {
        $this->payrollRun = $payrollRun;
        $this->employee = $employee;
        $this->payslip = $payslip;
        $this->company = app('active_company');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payslip - ' . $this->payrollRun->name . ' from ' . $this->company->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payslip',
            with: [
                'payrollRun' => $this->payrollRun,
                'employee' => $this->employee,
                'payslip' => $this->payslip,
                'company' => $this->company,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
