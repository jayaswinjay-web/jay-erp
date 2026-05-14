<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Invoice\UpdateInvoiceRequest;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use ScopesCompany;

    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $invoices = Invoice::where('company_id', $company->id)->paginate(20);
        return view('sales/invoices.index', compact('invoices'));
    }

    public function create()
    {
        
        return view('sales/invoices.create');
    }

    public function store(StoreInvoiceRequest $request)
    {
        $company = $this->currentCompany();
        
        $invoice = $this->invoiceService->create($company, $request->validated());
        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully');
    }

    public function show(Invoice $invoice)
    {
        
        return view('sales/invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        
        return view('sales/invoices.edit', compact('invoice'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        
        $this->invoiceService->update($invoice, $request->validated());
        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice)
    {
        
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully');
    }

    public function post(Invoice $invoice)
    {
        
        $this->invoiceService->post($invoice);
        return redirect()->route('invoices.index')->with('success', 'Invoice posted successfully');
    }

    public function sendEmail(Invoice $invoice)
    {
        
        $this->invoiceService->sendEmail($invoice);
        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice email sent');
    }

    public function recordPayment(Invoice $invoice)
    {
        
        $this->invoiceService->recordPayment($invoice, request()->all());
        return redirect()->route('invoices.show', $invoice)->with('success', 'Payment recorded');
    }

    public function generatePdf(Invoice $invoice)
    {
        
        return $this->invoiceService->generatePdf($invoice);
    }

    public function markOverdue()
    {
        $company = $this->currentCompany();
        
        $this->invoiceService->markOverdue($company);
        return redirect()->route('invoices.index')->with('success', 'Overdue invoices updated');
    }
}
