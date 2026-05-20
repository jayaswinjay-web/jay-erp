<?php

namespace App\Services;

use App\Models\PaymentGateway;
use App\Models\Payment;

class UpiPaymentService
{
    public function getUpiString(string $vpa, string $name, float $amount, string $reference, string $note = ''): string
    {
        $params = http_build_query([
            'pa' => $vpa,
            'pn' => $name,
            'am' => number_format($amount, 2, '.', ''),
            'tr' => $reference,
            'tn' => $note ?: 'Payment',
            'cu' => 'INR',
        ]);

        return 'upi://pay?' . $params;
    }

    public function generatePaymentLink(float $amount, string $reference, string $note = ''): array
    {
        $gateway = PaymentGateway::where('provider', 'upi')
            ->where('is_active', true)
            ->first();

        if (!$gateway) {
            throw new \Exception('No active UPI payment gateway configured');
        }

        $config = $gateway->configuration;
        $vpa = $config['vpa'] ?? null;
        $merchantName = $config['merchant_name'] ?? $gateway->name;

        if (!$vpa) {
            throw new \Exception('UPI VPA not configured');
        }

        $upiString = $this->getUpiString($vpa, $merchantName, $amount, $reference, $note);

        return [
            'upi_string' => $upiString,
            'vpa' => $vpa,
            'merchant_name' => $merchantName,
            'amount' => $amount,
            'reference' => $reference,
            'note' => $note,
            'gateway' => $gateway,
        ];
    }

    public function verifyPayment(string $reference): array
    {
        $payment = Payment::where('reference_number', $reference)->first();

        if (!$payment) {
            return [
                'verified' => false,
                'status' => 'not_found',
                'message' => 'Transaction reference not found',
            ];
        }

        return [
            'verified' => $payment->status === 'completed',
            'status' => $payment->status,
            'payment' => $payment,
            'message' => $payment->status === 'completed'
                ? 'Payment verified successfully'
                : 'Payment is ' . $payment->status,
        ];
    }
}
