<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Requests\Payment\UpdatePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use App\Services\UpiPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    use ScopesCompany;

    protected $paymentService;
    protected $upiPaymentService;
    protected $invoiceService;

    public function __construct(
        PaymentService $paymentService,
        UpiPaymentService $upiPaymentService,
        InvoiceService $invoiceService
    ) {
        $this->paymentService = $paymentService;
        $this->upiPaymentService = $upiPaymentService;
        $this->invoiceService = $invoiceService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $payments = Payment::where('company_id', $company->id)->paginate(20);
        return view('sales/payments.index', compact('payments'));
    }

    public function create()
    {
        
        return view('sales/payments.create');
    }

    public function store(StorePaymentRequest $request)
    {
        $company = $this->currentCompany();
        
        $payment = $this->paymentService->create($company, $request->validated());
        return redirect()->route('payments.index')->with('success', 'Payment created successfully');
    }

    public function show(Payment $payment)
    {
        
        return view('sales/payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        
        return view('sales/payments.edit', compact('payment'));
    }

    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        
        $this->paymentService->update($payment, $request->validated());
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully');
    }

    public function destroy(Payment $payment)
    {
        
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully');
    }

    public function financeIndex()
    {
        $company = $this->currentCompany();

        $payments = Payment::where('company_id', $company->id)
            ->with('invoice')
            ->latest('payment_date')
            ->paginate(20);

        return view('finance.payments.index', compact('payments'));
    }

    public function upiForm(Invoice $invoice)
    {
        $company = $this->currentCompany();

        if ($invoice->company_id !== $company->id) {
            abort(404);
        }

        $paymentLink = null;
        try {
            $reference = 'UPI-' . strtoupper(Str::random(12));
            $paymentLink = $this->upiPaymentService->generatePaymentLink(
                $invoice->balance_due > 0 ? $invoice->balance_due : $invoice->total,
                $reference,
                'Payment for ' . $invoice->invoice_number
            );
        } catch (\Exception $e) {
            $paymentLink = null;
        }

        return view('finance.payments.upi-form', compact('invoice', 'paymentLink'));
    }

    public function processUpiPayment(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $company = $this->currentCompany();
        $invoice = Invoice::where('company_id', $company->id)->findOrFail($validated['invoice_id']);

        $reference = 'UPI-' . strtoupper(Str::random(12));
        $paymentLink = $this->upiPaymentService->generatePaymentLink(
            $validated['amount'],
            $reference,
            'Payment for ' . $invoice->invoice_number
        );

        return response()->json($paymentLink);
    }

    public function confirmPayment(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'reference_number' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'nullable|date',
        ]);

        $company = $this->currentCompany();
        $invoice = Invoice::where('company_id', $company->id)->findOrFail($validated['invoice_id']);

        $gateway = \App\Models\PaymentGateway::where('provider', 'upi')
            ->where('is_active', true)
            ->first();

        $payment = Payment::create([
            'id' => (string) Str::ulid(),
            'company_id' => $company->id,
            'invoice_id' => $invoice->id,
            'customer_id' => $invoice->customer_id,
            'payment_number' => 'PAY-' . strtoupper(Str::random(10)),
            'payment_date' => $validated['payment_date'] ?? now()->toDateString(),
            'amount' => $validated['amount'],
            'payment_method' => 'online',
            'reference_number' => $validated['reference_number'],
            'status' => 'pending',
            'gateway_id' => $gateway?->id,
            'notes' => 'UPI Payment for ' . $invoice->invoice_number,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('finance.payments.index')
            ->with('success', 'Payment recorded successfully. Awaiting confirmation.');
    }
}
