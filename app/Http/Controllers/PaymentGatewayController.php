<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentGatewayController extends Controller
{
    use ScopesCompany;

    public function index()
    {
        $gateways = PaymentGateway::orderBy('name')->paginate(20);
        return view('settings.payment-gateways.index', compact('gateways'));
    }

    public function create()
    {
        return view('settings.payment-gateways.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|in:upi,stripe,paypal,razorpay,other',
            'configuration' => 'nullable|array',
            'configuration.vpa' => 'nullable|string',
            'configuration.merchant_name' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['id'] = (string) Str::ulid();
        $validated['is_active'] = $request->boolean('is_active');

        PaymentGateway::create($validated);

        return redirect()->route('settings.payment-gateways.index')
            ->with('success', 'Payment gateway created successfully');
    }

    public function edit(PaymentGateway $paymentGateway)
    {
        return view('settings.payment-gateways.form', compact('paymentGateway'));
    }

    public function update(Request $request, PaymentGateway $paymentGateway)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|in:upi,stripe,paypal,razorpay,other',
            'configuration' => 'nullable|array',
            'configuration.vpa' => 'nullable|string',
            'configuration.merchant_name' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $paymentGateway->update($validated);

        return redirect()->route('settings.payment-gateways.index')
            ->with('success', 'Payment gateway updated successfully');
    }

    public function destroy(PaymentGateway $paymentGateway)
    {
        $paymentGateway->delete();

        return redirect()->route('settings.payment-gateways.index')
            ->with('success', 'Payment gateway deleted successfully');
    }

    public function toggleActive(PaymentGateway $paymentGateway)
    {
        $paymentGateway->update(['is_active' => !$paymentGateway->is_active]);

        return redirect()->route('settings.payment-gateways.index')
            ->with('success', 'Payment gateway status updated');
    }
}
