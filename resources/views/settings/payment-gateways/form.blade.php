@extends('layouts.app')

@section('title', isset($paymentGateway) ? 'Edit Gateway' : 'Add Gateway')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('payment-gateways.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Back to Gateways</a>
    </div>

    <div class="card shadow-sm p-6 border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">{{ isset($paymentGateway) ? 'Edit Payment Gateway' : 'Add Payment Gateway' }}</h1>

        <form method="POST" action="{{ isset($paymentGateway) ? route('payment-gateways.update', $paymentGateway) : route('payment-gateways.store') }}">
            @csrf
            @if(isset($paymentGateway))
            @method('PUT')
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Gateway Name *</label>
                    <input type="text" name="name" class="input-field w-full @error('name') border-red-500 @enderror"
                           value="{{ old('name', $paymentGateway->name ?? '') }}" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Provider *</label>
                    <select name="provider" class="select-field w-full @error('provider') border-red-500 @enderror" required>
                        <option value="">Select provider</option>
                        <option value="upi" {{ old('provider', $paymentGateway->provider ?? '') == 'upi' ? 'selected' : '' }}>UPI</option>
                        <option value="stripe" {{ old('provider', $paymentGateway->provider ?? '') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                        <option value="paypal" {{ old('provider', $paymentGateway->provider ?? '') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                        <option value="razorpay" {{ old('provider', $paymentGateway->provider ?? '') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                        <option value="other" {{ old('provider', $paymentGateway->provider ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('provider') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-slate-200 pt-4">
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">UPI Configuration</h3>
                    <p class="text-xs text-slate-500 mb-3">These fields are used when provider is set to UPI.</p>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">VPA (UPI ID) *</label>
                            <input type="text" name="configuration[vpa]" class="input-field w-full"
                                   value="{{ old('configuration.vpa', $paymentGateway->configuration['vpa'] ?? '') }}"
                                   placeholder="merchant@upi">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Merchant Name *</label>
                            <input type="text" name="configuration[merchant_name]" class="input-field w-full"
                                   value="{{ old('configuration.merchant_name', $paymentGateway->configuration['merchant_name'] ?? '') }}"
                                   placeholder="Your Business Name">
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                           {{ old('is_active', $paymentGateway->is_active ?? false) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-slate-700">Active</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                <a href="{{ route('settings.payment-gateways.index') }}" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="btn-primary">{{ isset($paymentGateway) ? 'Update' : 'Create' }} Gateway</button>
            </div>
        </form>
    </div>
</div>
@endsection
