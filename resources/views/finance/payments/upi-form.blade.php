@extends('layouts.app')

@section('title', 'UPI Payment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Back</a>
    </div>

    <div class="card shadow-sm p-6 border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">UPI Payment</h1>

        @if($invoice)
        <div class="bg-slate-50 rounded-lg p-4 mb-6 border border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900 mb-3">Invoice Details</h2>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div><span class="text-slate-500">Invoice:</span> <span class="font-medium">{{ $invoice->invoice_number }}</span></div>
                <div><span class="text-slate-500">Amount:</span> <span class="font-medium">₹{{ number_format($invoice->total, 2) }}</span></div>
                <div><span class="text-slate-500">Customer:</span> <span class="font-medium">{{ $invoice->customer?->company_name ?? 'N/A' }}</span></div>
                <div><span class="text-slate-500">Due Date:</span> <span class="font-medium">{{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</span></div>
            </div>
        </div>
        @endif

        @if($paymentLink)
        <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold text-indigo-900 mb-3">Pay with UPI</h2>

            <div class="space-y-3 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-indigo-700 font-medium">VPA:</span>
                    <span class="text-indigo-900">{{ $paymentLink['vpa'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-indigo-700 font-medium">Merchant:</span>
                    <span class="text-indigo-900">{{ $paymentLink['merchant_name'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-indigo-700 font-medium">Amount:</span>
                    <span class="text-indigo-900 font-bold">₹{{ number_format($paymentLink['amount'], 2) }}</span>
                </div>
            </div>

            <div class="mt-4 p-3 bg-white rounded-lg border border-indigo-100">
                <p class="text-xs text-slate-500 mb-1">UPI Deep Link:</p>
                <a href="{{ $paymentLink['upi_string'] }}"
                   class="text-sm text-indigo-600 hover:text-indigo-800 break-all font-mono">
                    {{ $paymentLink['upi_string'] }}
                </a>
            </div>

            <div class="mt-4 p-3 bg-white rounded-lg border border-indigo-100">
                <p class="text-xs text-slate-500 mb-2">QR Code Text (scan with any UPI app):</p>
                <div class="bg-white p-3 inline-block rounded border border-slate-200">
                    <div class="font-mono text-xs text-slate-700 whitespace-pre-wrap break-all max-w-sm">
                        {{ $paymentLink['upi_string'] }}
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('finance.payments.upi.confirm') }}" class="mb-4">
            @csrf
            <input type="hidden" name="invoice_id" value="{{ $invoice?->id }}">
            <input type="hidden" name="reference_number" value="{{ $paymentLink['reference'] }}">
            <input type="hidden" name="amount" value="{{ $paymentLink['amount'] }}">
            <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                I've Paid - Confirm Payment
            </button>
        </form>
        @endif

        @if(!$paymentLink)
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
            <p class="text-sm text-amber-700">No active UPI payment gateway is configured. Please contact the administrator.</p>
        </div>
        @endif
    </div>

    @if($invoice)
    <div class="card shadow-sm p-6 border border-slate-200 mt-6">
        <h2 class="text-lg font-semibold text-slate-900 mb-4">Manual Payment Confirmation</h2>
        <p class="text-sm text-slate-500 mb-4">If you paid via other method or need to record a manual payment, use the form below.</p>

        <form method="POST" action="{{ route('finance.payments.upi.confirm') }}">
            @csrf
            <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Reference Number</label>
                    <input type="text" name="reference_number" class="input-field w-full" placeholder="UTR / Transaction ID" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Amount</label>
                    <input type="number" name="amount" step="0.01" class="input-field w-full" value="{{ $invoice->total }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Payment Date</label>
                <input type="date" name="payment_date" class="input-field w-full" value="{{ now()->format('Y-m-d') }}" required>
            </div>

            <button type="submit" class="btn-primary">
                Confirm Manual Payment
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
