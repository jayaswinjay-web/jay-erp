<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\CreditNote;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    private $journalEntryService;

    public function __construct(JournalEntryService $journalEntryService)
    {
        $this->journalEntryService = $journalEntryService;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $items = $data['items'] ?? [];
            $totals = $this->calculateTotals($items);
            $invoiceNumber = $this->generateNumber();
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'company_id' => $data['company_id'],
                'customer_id' => $data['customer_id'],
                'invoice_date' => $data['invoice_date'] ?? now()->toDateString(),
                'due_date' => $data['due_date'],
                'subtotal' => $totals['subtotal'],
                'discount_value' => $totals['discount'],
                'tax_amount' => $totals['tax'],
                'total' => $totals['total'],
                'balance_due' => $totals['total'],
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'] ?? null,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $item['discount'] ?? 0,
                    'tax_percent' => $item['tax_rate'] ?? 0,
                    'total' => ($item['quantity'] * $item['unit_price']) - ($item['discount'] ?? 0) + (($item['quantity'] * $item['unit_price'] - ($item['discount'] ?? 0)) * ($item['tax_rate'] ?? 0) / 100),
                ]);
            }
            if ($data['auto_post'] ?? false) {
                $this->post($invoice->id);
            }
            return $invoice->load('items');
        });
    }

    public function post(string $invoiceId)
    {
        return DB::transaction(function () use ($invoiceId) {
            $invoice = Invoice::findOrFail($invoiceId);
            if ($invoice->status !== 'draft') {
                throw new \Exception('Invoice can only be posted from draft status');
            }
            $invoice->update(['status' => 'sent']);
            $this->journalEntryService->createFromInvoice($invoiceId, 'post');
            return $invoice;
        });
    }

    public function recordPayment(string $invoiceId, array $paymentData)
    {
        return DB::transaction(function () use ($invoiceId, $paymentData) {
            $invoice = Invoice::findOrFail($invoiceId);
            $paymentAmount = $paymentData['amount'];
            if ($invoice->balance_due < $paymentAmount) {
                throw new \Exception('Payment amount exceeds balance due');
            }
            $payment = Payment::create([
                'company_id' => $invoice->company_id,
                'invoice_id' => $invoiceId,
                'customer_id' => $invoice->customer_id,
                'payment_date' => $paymentData['payment_date'] ?? now()->toDateString(),
                'amount' => $paymentAmount,
                'payment_method' => $paymentData['payment_method'],
                'reference_number' => $paymentData['reference'] ?? null,
                'notes' => $paymentData['notes'] ?? null,
            ]);
            $invoice->paid_amount += $paymentAmount;
            $invoice->balance_due = $invoice->total - $invoice->paid_amount;
            if ($invoice->balance_due <= 0) {
                $invoice->status = 'paid';
            }
            $invoice->save();
            $this->journalEntryService->createFromPayment($payment->id);
            return $payment;
        });
    }

    public function applyCreditNote(string $invoiceId, string $creditNoteId)
    {
        return DB::transaction(function () use ($invoiceId, $creditNoteId) {
            $invoice = Invoice::findOrFail($invoiceId);
            $creditNote = CreditNote::findOrFail($creditNoteId);
            if ($creditNote->remaining_balance <= 0) {
                throw new \Exception('Credit note has no remaining balance');
            }
            $applyAmount = min($invoice->balance_due, $creditNote->remaining_balance);
            $invoice->paid_amount += $applyAmount;
            $invoice->balance_due = $invoice->total - $invoice->paid_amount;
            if ($invoice->balance_due <= 0) {
                $invoice->status = 'paid';
            }
            $invoice->save();
            $creditNote->applied_amount += $applyAmount;
            $creditNote->remaining_balance = $creditNote->total - $creditNote->applied_amount;
            if ($creditNote->remaining_balance <= 0) {
                $creditNote->status = 'used';
            }
            $creditNote->save();
            return $invoice;
        });
    }

    public function markOverdue()
    {
        $now = now()->toDateString();
        return Invoice::where('due_date', '<', $now)
            ->whereNotIn('status', ['paid', 'void', 'refunded'])
            ->update(['status' => 'overdue']);
    }

    public function generateNumber()
    {
        $year = Carbon::now()->year;
        $lastInvoice = Invoice::where('invoice_number', 'like', "INV-{$year}-%")
            ->orderBy('invoice_number', 'desc')
            ->first();
        $nextNumber = 1;
        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $nextNumber = $lastNumber + 1;
        }
        return "INV-{$year}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function calculateTotals(array $items)
    {
        $subtotal = 0;
        $totalDiscount = 0;
        $totalTax = 0;
        foreach ($items as $item) {
            $itemSubtotal = $item['quantity'] * $item['unit_price'];
            $itemDiscount = $item['discount'] ?? 0;
            $itemTaxable = $itemSubtotal - $itemDiscount;
            $itemTax = $itemTaxable * ($item['tax_rate'] ?? 0) / 100;
            $subtotal += $itemSubtotal;
            $totalDiscount += $itemDiscount;
            $totalTax += $itemTax;
        }
        $total = $subtotal - $totalDiscount + $totalTax;
        return [
            'subtotal' => $subtotal,
            'discount' => $totalDiscount,
            'tax' => $totalTax,
            'total' => $total,
        ];
    }

    public function getAgingReport(string $companyId, ?string $customerId)
    {
        $query = Invoice::where('company_id', $companyId)
            ->whereNotIn('status', ['paid', 'void', 'refunded'])
            ->with('customer');
        if ($customerId) {
            $query->where('customer_id', $customerId);
        }
        $invoices = $query->get();
        $today = now();
        $buckets = [];
        foreach ($invoices as $invoice) {
            $daysPastDue = $invoice->due_date->lt($today) ? $today->diffInDays($invoice->due_date) : 0;
            $bucket = 'current';
            if ($daysPastDue > 0) {
                if ($daysPastDue <= 30) $bucket = '1-30';
                elseif ($daysPastDue <= 60) $bucket = '31-60';
                elseif ($daysPastDue <= 90) $bucket = '61-90';
                else $bucket = '90+';
            }
            $customerId = $invoice->customer_id;
            if (!isset($buckets[$customerId])) {
                $buckets[$customerId] = [
                    'customer_name' => $invoice->customer->name,
                    'current' => 0,
                    '1-30' => 0,
                    '31-60' => 0,
                    '61-90' => 0,
                    '90+' => 0,
                    'total' => 0,
                ];
            }
            $buckets[$customerId][$bucket] += $invoice->balance_due;
            $buckets[$customerId]['total'] += $invoice->balance_due;
        }
        return array_values($buckets);
    }

    public function generatePdf(string $invoiceId)
    {
        $invoice = Invoice::with(['items', 'company', 'customer'])->findOrFail($invoiceId);
        $pdf = Pdf::loadView('invoices.pdf', ['invoice' => $invoice]);
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }
}
