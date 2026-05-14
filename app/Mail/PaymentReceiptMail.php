<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;
    public $company;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
        $this->company = app('active_company');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Receipt #' . $this->payment->id . ' from ' . $this->company->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-receipt',
            with: [
                'payment' => $this->payment,
                'company' => $this->company,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
